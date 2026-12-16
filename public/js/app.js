(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  const formatRupiah = (value) =>
    'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value) || 0);

  const formatDateTime = (iso) => {
    if (!iso) return '—';
    const date = new Date(iso);
    if (Number.isNaN(date.getTime())) return iso;
    return new Intl.DateTimeFormat('id-ID', {
      dateStyle: 'medium',
      timeStyle: 'short',
    }).format(date);
  };

  async function api(path, options = {}) {
    const headers = {
      Accept: 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      ...(options.headers || {}),
    };

    if (csrf) headers['X-CSRF-TOKEN'] = csrf;

    let body = options.body;
    if (body && typeof body !== 'string' && !(body instanceof FormData)) {
      headers['Content-Type'] = 'application/json';
      body = JSON.stringify(body);
    }

    let response;
    try {
      response = await fetch(path, {
        credentials: 'same-origin',
        ...options,
        body,
        headers,
      });
    } catch (error) {
      const failure = new Error('Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.');
      failure.status = 0;
      throw failure;
    }

    let data = null;
    const text = await response.text();
    if (text) {
      try {
        data = JSON.parse(text);
      } catch (error) {
        data = null;
      }
    }

    if (!response.ok) {
      const failure = new Error(data?.message || 'Permintaan gagal diproses.');
      failure.status = response.status;
      failure.data = data;
      failure.errors = data?.errors || {};
      throw failure;
    }

    return data;
  }

  function toast(message, type = 'info') {
    let stack = document.querySelector('.toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.className = 'toast-stack';
      document.body.appendChild(stack);
    }

    const item = document.createElement('div');
    item.className = 'toast-item' + (type === 'error' ? ' is-error' : '');
    item.textContent = message;
    stack.appendChild(item);

    window.setTimeout(() => {
      item.style.opacity = '0';
      item.style.transform = 'translateY(6px)';
      item.style.transition = 'opacity 160ms ease, transform 160ms ease';
      window.setTimeout(() => item.remove(), 200);
    }, 4200);
  }

  function setLoading(button, loading, label) {
    if (!button) return;
    if (loading) {
      button.dataset.label = button.innerHTML;
      button.disabled = true;
      button.innerHTML = `<span class="loading-line"></span> ${label || 'Memproses'}`;
    } else {
      button.disabled = false;
      if (button.dataset.label) button.innerHTML = button.dataset.label;
    }
  }

  function clearErrors(form) {
    form.querySelectorAll('[data-field-error]').forEach((node) => {
      node.textContent = '';
    });
    form.querySelectorAll('.is-invalid').forEach((node) => node.classList.remove('is-invalid'));
  }

  function showErrors(form, errors) {
    Object.entries(errors || {}).forEach(([field, messages]) => {
      const key = field.split('.').slice(0, 2).join('.');
      const target = form.querySelector(`[data-field-error="${field}"]`) ||
        form.querySelector(`[data-field-error="${key}"]`);
      if (target) target.textContent = messages[0];
      const input = form.querySelector(`[name="${field}"]`) || form.querySelector(`[name="${key}"]`);
      if (input) input.classList.add('is-invalid');
    });
  }

  /* ---------------------------------------------------------------- Checkout */

  const checkoutForm = document.querySelector('[data-checkout-form]');

  if (checkoutForm) {
    const weight = Number(checkoutForm.dataset.weight || 0);
    const items = JSON.parse(checkoutForm.dataset.items || '[]');
    const subtotal = Number(checkoutForm.dataset.subtotal || 0);
    const ratesUrl = checkoutForm.dataset.ratesUrl;
    const ordersUrl = checkoutForm.dataset.ordersUrl;
    const successBase = checkoutForm.dataset.successBase;

    const courierBox = document.querySelector('[data-courier-options]');
    const shippingLabel = document.querySelector('[data-shipping-cost]');
    const totalLabel = document.querySelector('[data-order-total]');
    const submitButton = checkoutForm.querySelector('[type="submit"]');

    let quotes = [];

    const selectedService = () => {
      const checked = checkoutForm.querySelector('input[name="courier_service"]:checked');
      return checked ? checked.value : null;
    };

    const renderTotals = () => {
      const quote = quotes.find((item) => item.code === selectedService());
      const cost = quote ? quote.cost : 0;
      if (shippingLabel) shippingLabel.textContent = quote ? formatRupiah(cost) : 'Pilih layanan';
      if (totalLabel) totalLabel.textContent = formatRupiah(subtotal + cost);
    };

    const renderRates = () => {
      if (!courierBox) return;
      courierBox.innerHTML = '';

      quotes.forEach((quote, index) => {
        const label = document.createElement('label');
        label.className = 'courier-option';
        label.innerHTML = `
          <input type="radio" name="courier_service" value="${quote.code}" ${index === 0 ? 'checked' : ''}>
          <span>
            <span class="courier-name">${quote.label}</span>
            <span class="courier-meta d-block">${quote.eta} · maks. 1 kg pertama</span>
          </span>
          <span class="courier-cost">${formatRupiah(quote.cost)}</span>
        `;
        courierBox.appendChild(label);
      });

      courierBox.querySelectorAll('input[name="courier_service"]').forEach((input) => {
        input.addEventListener('change', () => {
          courierBox.querySelectorAll('.courier-option').forEach((option) => {
            option.classList.toggle('is-selected', option.querySelector('input').checked);
          });
          renderTotals();
        });
      });

      courierBox.querySelector('.courier-option')?.classList.add('is-selected');
      renderTotals();
    };

    const loadRates = async () => {
      if (!ratesUrl) return;
      if (courierBox) {
        courierBox.innerHTML = '<div class="meta">Menghitung ongkos kirim…</div>';
      }
      try {
        const response = await api(`${ratesUrl}?weight_grams=${weight}`);
        quotes = response.data || [];
        renderRates();
      } catch (error) {
        if (courierBox) {
          courierBox.innerHTML = `<div class="notice notice-danger">${error.message} <button type="button" class="btn btn-quiet btn-sm" data-retry-rates>Coba lagi</button></div>`;
          courierBox.querySelector('[data-retry-rates]')?.addEventListener('click', loadRates);
        }
      }
    };

    loadRates();

    checkoutForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      clearErrors(checkoutForm);

      const service = selectedService();
      if (!service) {
        toast('Pilih layanan pengiriman terlebih dahulu.', 'error');
        return;
      }

      const formData = new FormData(checkoutForm);
      const payload = {
        recipient_name: formData.get('recipient_name'),
        recipient_phone: formData.get('recipient_phone'),
        address: formData.get('address'),
        city: formData.get('city'),
        postal_code: formData.get('postal_code'),
        courier_service: service,
        payment_method: formData.get('payment_method'),
        notes: formData.get('notes') || null,
        items,
      };

      setLoading(submitButton, true, 'Membuat pesanan');

      try {
        const response = await api(ordersUrl, { method: 'POST', body: payload });
        window.location.href = `${successBase}/${response.data.id}`;
      } catch (error) {
        if (error.status === 422) {
          showErrors(checkoutForm, error.errors);
          toast('Periksa kembali data pengiriman.', 'error');
        } else if (error.status === 401) {
          window.location.href = '/masuk';
          return;
        } else if (error.status === 419) {
          window.location.reload();
          return;
        } else {
          toast(error.message, 'error');
        }
        setLoading(submitButton, false);
      }
    });
  }

  /* ------------------------------------------------------------- Order actions */

  document.querySelectorAll('[data-pay-order]').forEach((button) => {
    button.addEventListener('click', async () => {
      setLoading(button, true, 'Memproses');
      try {
        await api(`/api/v1/orders/${button.dataset.payOrder}/pay`, { method: 'POST' });
        toast('Pembayaran diterima.');
        window.location.reload();
      } catch (error) {
        toast(error.message, 'error');
        setLoading(button, false);
      }
    });
  });

  const cancelHandlers = [
    ['[data-cancel-order]', (button) => `/api/v1/orders/${button.dataset.cancelOrder}/cancel`, 'Batalkan pesanan ini?'],
    ['[data-admin-cancel-order]', (button) => `/api/v1/orders/${button.dataset.adminCancelOrder}/cancel`, 'Batalkan pesanan ini?'],
    ['[data-cancel-shipment]', (button) => `/api/v1/shipments/${button.dataset.cancelShipment}/cancel`, 'Batalkan permintaan pengiriman ini?'],
  ];

  cancelHandlers.forEach(([selector, url, question]) => {
    document.querySelectorAll(selector).forEach((button) => {
      button.addEventListener('click', async () => {
        if (!window.confirm(question)) return;
        setLoading(button, true, 'Membatalkan');
        try {
          await api(url(button), {
            method: 'PATCH',
            body: { reason: 'Dibatalkan dari dasbor toko' },
          });
          toast('Pesanan atau pengiriman dibatalkan.');
          window.location.reload();
        } catch (error) {
          toast(error.message, 'error');
          setLoading(button, false);
        }
      });
    });
  });

  /* ------------------------------------------------------ Admin shipment flow */

  document.querySelectorAll('[data-create-shipment]').forEach((button) => {
    button.addEventListener('click', async () => {
      setLoading(button, true, 'Membuat resi');
      try {
        const response = await api('/api/v1/shipments', {
          method: 'POST',
          headers: {
            'Idempotency-Key': `web-${button.dataset.createShipment}-${crypto.randomUUID()}`,
          },
          body: { order_id: Number(button.dataset.createShipment) },
        });
        toast(`Resi ${response.data.tracking_number} dibuat.`);
        window.location.reload();
      } catch (error) {
        toast(error.message, 'error');
        setLoading(button, false);
      }
    });
  });

  document.querySelectorAll('[data-simulate-scan]').forEach((button) => {
    button.addEventListener('click', async () => {
      setLoading(button, true, 'Mengirim webhook');
      try {
        const response = await api(`/api/v1/shipments/${button.dataset.simulateScan}/simulate-scan`, {
          method: 'POST',
        });
        toast(response.data.status_label || 'Status paket diperbarui.');
        window.location.reload();
      } catch (error) {
        toast(error.message, 'error');
        setLoading(button, false);
      }
    });
  });

  /* ---------------------------------------------------- Public tracking refresh */

  document.querySelectorAll('[data-refresh-tracking]').forEach((button) => {
    button.addEventListener('click', async () => {
      setLoading(button, true, 'Memeriksa');
      try {
        const response = await api(`/api/v1/tracking/${button.dataset.refreshTracking}`);
        const shipment = response.data;
        const statusLabel = document.querySelector('[data-status-label]');
        const timeline = document.querySelector('[data-timeline]');
        const updated = document.querySelector('[data-last-update]');

        if (statusLabel) statusLabel.textContent = shipment.status_label;
        if (updated) updated.textContent = formatDateTime(new Date().toISOString());

        if (timeline && Array.isArray(shipment.tracks)) {
          timeline.innerHTML = '';
          shipment.tracks.forEach((track, index) => {
            const item = document.createElement('li');
            item.className = 'timeline-item' + (index === 0 ? ' is-latest is-current' : '');
            const title = document.createElement('div');
            title.className = 'timeline-title';
            const name = document.createElement('span');
            name.textContent = track.status_label;
            const time = document.createElement('time');
            time.textContent = formatDateTime(track.occurred_at);
            title.append(name, time);
            const desc = document.createElement('p');
            desc.className = 'timeline-desc';
            desc.textContent = track.description;
            const place = document.createElement('p');
            place.className = 'timeline-place';
            place.textContent = track.location;
            item.append(title, desc, place);
            timeline.appendChild(item);
          });
        }

        toast('Status terbaru diterima dari API.');
      } catch (error) {
        toast(error.message, 'error');
      } finally {
        setLoading(button, false);
      }
    });
  });

  /* ----------------------------------------------------------- Mobile sidebar */

  const toggle = document.querySelector('[data-admin-toggle]');
  const sidebar = document.querySelector('.admin-sidebar');
  const backdrop = document.querySelector('[data-admin-backdrop]');

  if (toggle && sidebar) {
    const close = () => {
      sidebar.classList.remove('is-open');
      backdrop?.classList.remove('is-open');
    };

    toggle.addEventListener('click', () => {
      sidebar.classList.toggle('is-open');
      backdrop?.classList.toggle('is-open');
    });

    backdrop?.addEventListener('click', close);
  }
})();
