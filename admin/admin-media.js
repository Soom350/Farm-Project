(function () {
  const modal = document.getElementById('media-picker');
  if (!modal) return;

  const grid = modal.querySelector('[data-media-grid]');
  const modalFileInput = modal.querySelector('[data-media-upload]');
  const targetInput = { current: null, preview: null };
  let items = [];

  const escapeHtml = (value) =>
    String(value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');

  const closeModal = () => {
    modal.hidden = true;
    document.body.classList.remove('media-picker-open');
  };

  const applySelection = (field, path, url) => {
    if (!field) return;
    const input = field.querySelector('[data-media-input]');
    const preview = field.querySelector('[data-media-preview]');
    const placeholder = field.querySelector('[data-media-placeholder]');
    if (input) input.value = path;
    if (preview) {
      preview.src = url;
      preview.hidden = false;
    }
    placeholder?.setAttribute('hidden', 'hidden');
    field.classList.remove('is-uploading');
  };

  const setFieldUploading = (field, uploading) => {
    if (!field) return;
    field.classList.toggle('is-uploading', uploading);
  };

  const uploadFile = async (file) => {
    if (!window.ADMIN_MEDIA_UPLOAD_URL) {
      return { ok: false, error: 'Configuration upload manquante.' };
    }

    const fd = new FormData();
    fd.append('action', 'upload');
    fd.append('_csrf', window.ADMIN_CSRF || '');
    fd.append('file', file);

    const res = await fetch(window.ADMIN_MEDIA_UPLOAD_URL, {
      method: 'POST',
      body: fd,
      credentials: 'same-origin',
    });
    const data = await res.json().catch(() => null);

    if (!res.ok || !data || !data.ok) {
      return { ok: false, error: (data && data.error) || 'Upload impossible.' };
    }

    return data;
  };

  const handleDeviceFile = async (field, fileInput) => {
    const file = fileInput.files && fileInput.files[0];
    if (!field || !file) return;

    const preview = field.querySelector('[data-media-preview]');
    const placeholder = field.querySelector('[data-media-placeholder]');
    const localUrl = URL.createObjectURL(file);

    if (preview) {
      preview.src = localUrl;
      preview.hidden = false;
    }
    placeholder?.setAttribute('hidden', 'hidden');
    setFieldUploading(field, true);

    try {
      const data = await uploadFile(file);
      if (data.ok && data.path && data.url) {
        applySelection(field, data.path, data.url);
      } else {
        alert(data.error || 'Upload impossible.');
        const input = field.querySelector('[data-media-input]');
        if (input) input.value = '';
        if (preview) {
          preview.hidden = true;
          preview.removeAttribute('src');
        }
        placeholder?.removeAttribute('hidden');
      }
    } catch (error) {
      alert('Upload impossible.');
      if (preview) {
        preview.hidden = true;
        preview.removeAttribute('src');
      }
      placeholder?.removeAttribute('hidden');
    } finally {
      URL.revokeObjectURL(localUrl);
      setFieldUploading(field, false);
      fileInput.value = '';
    }
  };

  const showGridMessage = (message) => {
    if (!grid) return;
    grid.innerHTML = `<p class="media-picker__empty">${escapeHtml(message)}</p>`;
  };

  const renderGrid = () => {
    if (!grid) return;
    grid.innerHTML = '';

    if (!items.length) {
      showGridMessage('Aucune image disponible.');
      return;
    }

    items.forEach((item) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'media-picker__item';
      btn.innerHTML = `<img src="${escapeHtml(item.url)}" alt="${escapeHtml(item.name)}" loading="lazy"><span>${escapeHtml(item.name)}</span>`;
      btn.addEventListener('click', () => {
        const field = targetInput.current?.closest('[data-media-field]');
        applySelection(field, item.path, item.url);
        closeModal();
      });
      grid.appendChild(btn);
    });
  };

  const loadItems = async () => {
    if (!window.ADMIN_MEDIA_LIST_URL) {
      showGridMessage('Configuration mediatheque manquante.');
      return;
    }

    try {
      const res = await fetch(window.ADMIN_MEDIA_LIST_URL, { credentials: 'same-origin' });
      const data = await res.json().catch(() => null);

      if (!res.ok || !data || !data.ok) {
        showGridMessage((data && data.error) || 'Impossible de charger la mediatheque.');
        return;
      }

      items = Array.isArray(data.items) ? data.items : [];
      renderGrid();
    } catch (error) {
      showGridMessage('Impossible de charger la mediatheque.');
    }
  };

  document.querySelectorAll('[data-media-device]').forEach((fileInput) => {
    fileInput.addEventListener('change', () => {
      const field = fileInput.closest('[data-media-field]');
      handleDeviceFile(field, fileInput);
    });
  });

  document.querySelectorAll('[data-media-open]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const field = btn.closest('[data-media-field]');
      if (!field) return;
      targetInput.current = field.querySelector('[data-media-input]');
      targetInput.preview = field.querySelector('[data-media-preview]');
      modal.hidden = false;
      document.body.classList.add('media-picker-open');
      await loadItems();
    });
  });

  document.querySelectorAll('[data-media-clear]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const field = btn.closest('[data-media-field]');
      if (!field) return;
      const input = field.querySelector('[data-media-input]');
      const preview = field.querySelector('[data-media-preview]');
      const placeholder = field.querySelector('[data-media-placeholder]');
      if (input) input.value = '';
      if (preview) {
        preview.hidden = true;
        preview.removeAttribute('src');
      }
      placeholder?.removeAttribute('hidden');
      field.classList.remove('is-uploading');
    });
  });

  modal.querySelectorAll('[data-media-close]').forEach((el) => {
    el.addEventListener('click', closeModal);
  });

  if (modalFileInput) {
    modalFileInput.addEventListener('change', async () => {
      const file = modalFileInput.files && modalFileInput.files[0];
      if (!file) return;

      const field = targetInput.current?.closest('[data-media-field]');
      setFieldUploading(field, true);

      try {
        const data = await uploadFile(file);
        if (data.ok && data.path && data.url) {
          applySelection(field, data.path, data.url);
          await loadItems();
          closeModal();
        } else {
          alert(data.error || 'Upload impossible.');
        }
      } catch (error) {
        alert('Upload impossible.');
      } finally {
        setFieldUploading(field, false);
        modalFileInput.value = '';
      }
    });
  }
})();
