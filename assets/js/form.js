/* Formulario del cierre (#agendar / #book): envía sin recargar y lleva a la página de gracias.
   Sin este script el formulario igual se puede mandar, pero el servidor lo rechaza (necesita el tiempo en pantalla). */
(function () {
	const t0 = Date.now();
	document.addEventListener('submit', async e => {
		const f = e.target;
		if (!f.classList || !f.classList.contains('lh-cf')) return;
		e.preventDefault();
		const msg = f.querySelector('.lh-form-msg'), btn = f.querySelector('.lh-cf-btn');
		const say = k => { msg.textContent = f.dataset[k]; msg.hidden = false; };
		msg.hidden = true;
		if (!f.checkValidity()) { f.reportValidity(); return; }
		f.elements.lh_e.value = ((Date.now() - t0) / 1000).toFixed(1);
		const label = btn.textContent;
		btn.disabled = true; btn.textContent = f.dataset.sending;
		const body = new FormData(f); body.append('lh_ajax', '1');
		try {
			const r = await fetch(f.action, { method: 'POST', body, credentials: 'same-origin', headers: { Accept: 'application/json' } });
			const j = await r.json().catch(() => ({}));
			if (r.ok && j.ok) {
				if (window.fbq) try { window.fbq('track', 'Lead'); } catch (x) {}
				if (window.gtag) try { window.gtag('event', 'generate_lead'); } catch (x) {}
				location.href = j.url || f.dataset.thanks;
				return;
			}
			say(j.code === 'rate' ? 'errRate' : j.code === 'req' ? 'errReq' : 'errSend');
		} catch (x) { say('errSend'); }
		btn.disabled = false; btn.textContent = label;
	});
})();
