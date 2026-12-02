@php($pageSlug = 'auth-supabase-callback')
@extends('layouts.app')
@section('content')
<section class="services"><article class="service-card auth-panel"><div class="service-card__body">
    <p id="supabase-callback-status" aria-live="polite">{{ __('site.auth.verify.checking') }}</p>
    <form method="post" action="{{ route('supabase.callback', absolute: false) }}" id="supabase-recovery-form" class="form form--narrow" hidden>
        <p class="form-help">{{ __('site.auth.password_help') }}</p>
        <div class="field"><label>{{ __('site.auth.password') }}</label><input class="form-control" name="password" type="password" autocomplete="new-password" required></div>
        <div class="field"><label>{{ __('site.auth.password_confirm') }}</label><input class="form-control" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="btn btn--primary" type="submit">{{ __('site.auth.reset.submit') }}</button>
    </form>
    <a id="recovery-retry" href="{{ route('admin.password.request', absolute: false) }}" hidden>{{ __('site.auth.forgot.submit') }}</a>
    <a id="recovery-admin-login" href="{{ route('admin.login', absolute: false) }}" hidden>{{ __('admin.login.title') }}</a>
    <a id="supabase-login-link" class="btn btn--primary" href="{{ route('login', absolute: false) }}" hidden>{{ __('site.auth.verify_required.login') }}</a>
</div></article></section>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const i18n = {
        checking: @json(__('site.auth.verify.checking')),
        confirmed: @json(__('site.auth.verify.success')),
        invalid: @json(__('site.auth.err.verify_link')),
        recovery: @json(__('site.auth.callback.recovery_prompt')),
        mismatch: @json(__('site.auth.callback.recovery_mismatch')),
        recovery_failed: @json(__('site.auth.callback.recovery_failed')),
        same: @json(__('site.auth.callback.password_same')),
        weak: @json(__('site.auth.password_help')),
        limited: @json(__('site.auth.err.too_many')),
        recovery_done: @json(__('site.auth.reset.done')),
        missing: @json(__('site.auth.err.supabase_unavailable')),
    };
    const hash = new URLSearchParams(window.location.hash.replace(/^#/, ''));
    const query = new URLSearchParams(window.location.search);
    const status = document.getElementById('supabase-callback-status');
    const recovery = document.getElementById('supabase-recovery-form');
    const login = document.getElementById('supabase-login-link');
    const supabaseUrl = @json(rtrim((string) config('services.supabase.url'), '/'));
    const anonKey = @json((string) config('services.supabase.anon_key'));
    let accessToken = hash.get('access_token');
    const tokenHash = query.get('token_hash');
    const type = (hash.get('type') || query.get('type') || '').toLowerCase();
    const error = query.get('error_description') || hash.get('error_description') || query.get('error') || hash.get('error');
    const verifyTypes = ['signup', 'email', 'magiclink', 'invite', 'email_change'];

    if (window.location.hash || window.location.search) {
        history.replaceState(null, '', window.location.pathname);
    }

    if (!supabaseUrl || !anonKey) {
        status.textContent = i18n.missing;
        return;
    }

    if (error) {
        status.textContent = i18n.invalid;
        return;
    }

    function supabaseRequest(path, { method = 'GET', token = anonKey, body } = {}) {
        const headers = { apikey: anonKey, Authorization: 'Bearer ' + token };
        const init = { method, headers };
        if (body !== undefined) {
            headers['Content-Type'] = 'application/json';
            init.body = JSON.stringify(body);
        }
        return fetch(supabaseUrl + path, init);
    }

    function showLogin(message) {
        status.textContent = message;
        login.hidden = false;
    }

    function requestNewLink() {
        recovery.hidden = true;
        status.textContent = i18n.invalid;
        document.getElementById('recovery-retry').hidden = false;
    }

    if (type === 'recovery') {
        if (!accessToken && tokenHash) {
            try {
                const verified = await supabaseRequest('/auth/v1/verify', {
                    method: 'POST', body: { type: 'recovery', token_hash: tokenHash },
                });
                if (verified.ok) accessToken = (await verified.json()).access_token;
            } catch {
                status.textContent = i18n.missing;
                return;
            }
        }
        if (!accessToken) {
            requestNewLink();
            return;
        }
        status.textContent = i18n.recovery;
        recovery.hidden = false;
        recovery.addEventListener('submit', async (event) => {
            event.preventDefault();
            const password = recovery.elements.password.value;
            const confirmation = recovery.elements.password_confirmation.value;
            if (password !== confirmation) {
                status.textContent = i18n.mismatch;
                return;
            }
            let response;
            try {
                response = await supabaseRequest('/auth/v1/user', {
                method: 'PUT',
                token: accessToken,
                body: { password },
                });
            } catch {
                status.textContent = i18n.missing;
                return;
            }
            if (!response.ok) {
                const details = await response.json().catch(() => ({}));
                const code = details.error_code || details.code;
                if (response.status === 401 || ['session_expired', 'session_not_found', 'bad_jwt'].includes(code)) {
                    requestNewLink();
                } else {
                    status.textContent = code === 'same_password' ? i18n.same
                        : code === 'weak_password' ? i18n.weak
                        : response.status === 429 ? i18n.limited
                        : details.msg || details.message || i18n.recovery_failed;
                }
                return;
            }
            recovery.hidden = true;
            showLogin(i18n.recovery_done);
            document.getElementById('recovery-admin-login').hidden = false;
        });
        return;
    }

    let confirmed = false;
    if (tokenHash) {
        const verifyType = verifyTypes.includes(type) ? type : 'signup';
        const response = await supabaseRequest('/auth/v1/verify', {
            method: 'POST',
            body: { type: verifyType, token_hash: tokenHash },
        });
        confirmed = response.ok;
    } else if (accessToken) {
        const response = await supabaseRequest('/auth/v1/user', { token: accessToken });
        if (response.ok) {
            const user = await response.json();
            confirmed = Boolean(user.email_confirmed_at || user.confirmed_at);
        }
    }

    if (confirmed) {
        showLogin(i18n.confirmed);
        return;
    }

    status.textContent = i18n.invalid;
});
</script>
@endsection
