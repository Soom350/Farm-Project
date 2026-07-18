(function () {
  const panel = document.getElementById('order-documents');
  const config = window.ORDER_DOCUMENTS_CONFIG;
  if (!panel || !config) return;

  const i18n = config.i18n || {};
  const alertBox = panel.querySelector('[data-docs-alert]');

  const showAlert = (message, isError) => {
    if (!alertBox) return;
    alertBox.hidden = false;
    alertBox.textContent = message;
    alertBox.classList.toggle('is-error', !!isError);
  };

  const setBusy = (busy) => {
    panel.classList.toggle('is-busy', busy);
  };

  const formatGeneratedAt = (date) => {
    if (!i18n.generatedAt) return date;
    return i18n.generatedAt.replace(':date', date);
  };

  const formatGenerated = (label) => {
    if (!i18n.generated) return label;
    return i18n.generated.replace(':label', label);
  };

  const formatNotifyFail = (error) => {
    if (!i18n.notifyFail) return error;
    return i18n.notifyFail.replace(':error', error);
  };

  const updateCard = (type, payload) => {
    const card = panel.querySelector(`[data-doc-type="${type}"]`);
    if (!card || !payload) return;

    const meta = card.querySelector('[data-doc-meta]');
    const download = card.querySelector('[data-doc-download]');
    const print = card.querySelector('[data-doc-print]');

    if (meta) {
      meta.textContent = payload.generated_at
        ? formatGeneratedAt(payload.generated_at)
        : formatGeneratedAt('');
    }
    if (download && payload.download_url) {
      download.href = payload.download_url;
      download.hidden = false;
    }
    if (print && payload.print_url) {
      print.href = payload.print_url;
      print.hidden = false;
    }
  };

  const postGenerate = async (documentType, notifyCustomer) => {
    const fd = new FormData();
    fd.append('_csrf', config.csrf || '');
    fd.append('order_ref', config.orderRef || '');
    fd.append('document_type', documentType);
    if (notifyCustomer) {
      fd.append('notify_customer', '1');
    }

    const res = await fetch(config.apiUrl, {
      method: 'POST',
      body: fd,
      credentials: 'same-origin',
    });

    const data = await res.json().catch(() => null);
    if (!res.ok || !data || !data.ok) {
      throw new Error((data && data.error) || i18n.genImpossible || 'Generation failed.');
    }

    return data;
  };

  const handleGenerate = async (type, notifyCustomer) => {
    setBusy(true);
    try {
      const data = await postGenerate(type, notifyCustomer);

      if (type === 'all' && data.documents) {
        Object.keys(data.documents).forEach((docType) => {
          updateCard(docType, data.documents[docType]);
        });
        showAlert(i18n.allGenerated || 'Done.', false);
        return;
      }

      updateCard(type, data.document || {});
      let message = formatGenerated(config.labels[type] || 'Document');
      if (notifyCustomer) {
        message += data.customer_notified
          ? (i18n.notifyOk || '')
          : formatNotifyFail(data.notify_error || i18n.unknownError || 'error');
      }
      showAlert(message, false);
    } catch (error) {
      showAlert(error.message || i18n.genError || 'Error', true);
    } finally {
      setBusy(false);
    }
  };

  panel.querySelector('[data-docs-generate-all]')?.addEventListener('click', () => {
    handleGenerate('all', false);
  });

  panel.querySelectorAll('[data-docs-generate]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const type = btn.getAttribute('data-docs-generate');
      if (type) handleGenerate(type, false);
    });
  });

  panel.querySelectorAll('[data-docs-generate-notify]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const type = btn.getAttribute('data-docs-generate-notify');
      if (type) handleGenerate(type, true);
    });
  });
})();
