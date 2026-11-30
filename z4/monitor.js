(() => {
    const table = document.getElementById('monitor-table');
    const enabled = document.getElementById('alarm-enabled');
    const tone = document.getElementById('alarm-tone');
    const note = document.getElementById('alarm-note');
    const audio = new Audio();
    let playing = false;
    try {
        enabled.checked = localStorage.getItem('lab4-alarm') !== 'off';
        const stored = localStorage.getItem('lab4-tone');
        if (['1','2','3'].includes(stored)) tone.value = stored;
    } catch (_) {}
    function footer() {
        document.getElementById('alarm-footer-text').textContent = enabled.checked ? 'Alarm włączony' : 'Alarm wyłączony';
        document.getElementById('alarm-waves').style.display = enabled.checked ? '' : 'none';
        document.getElementById('alarm-muted').style.display = enabled.checked ? 'none' : '';
        try { localStorage.setItem('lab4-alarm', enabled.checked ? 'on' : 'off'); localStorage.setItem('lab4-tone', tone.value); } catch (_) {}
    }
    async function play(force = false) {
        if ((!enabled.checked && !force) || playing) return;
        playing = true;
        audio.src = `audio/alarm${tone.value}.mp3`;
        try { await audio.play(); note.textContent = ''; }
        catch (_) { note.textContent = 'Kliknij „Aktywuj / testuj dźwięk”, aby zezwolić na odtwarzanie.'; playing = false; }
    }
    audio.addEventListener('ended', () => { playing = false; });
    audio.addEventListener('error', () => { playing = false; });
    function checkAlarm() { if (table.querySelector('[data-monitor-alarm="1"]')) play(); }
    enabled.addEventListener('change', () => { footer(); if (!enabled.checked) { audio.pause(); playing = false; } else checkAlarm(); });
    tone.addEventListener('change', footer);
    document.getElementById('alarm-test').addEventListener('click', () => { enabled.checked = true; footer(); audio.pause(); playing = false; play(true); });
    footer(); checkAlarm();
    async function refresh() {
        try {
            const url = new URL(location.href); url.searchParams.set('data','1');
            const response = await fetch(url, {cache:'no-store', credentials:'same-origin'});
            if (response.redirected) { location.href = response.url; return; }
            if (!response.ok) throw new Error('Błąd aktualizacji');
            table.innerHTML = await response.text(); checkAlarm();
        } catch (_) { note.textContent = 'Nie udało się odświeżyć; ponowienie za 10 s.'; }
        setTimeout(refresh,10000);
    }
    setTimeout(refresh,10000);
})();
