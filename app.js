(() => {
    const $ = (selector) => document.querySelector(selector);
    const toast = $('#toast');
    let toastTimer;

    function showToast(message) {
        toast.textContent = message;
        toast.classList.add('visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('visible'), 2200);
    }

    function updateClock() {
        const now = new Date();
        $('#live-clock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
    }
    updateClock();
    setInterval(updateClock, 1000);

    async function refreshTelemetry() {
        try {
            const response = await fetch('api/telemetry.php', { cache: 'no-store' });
            if (!response.ok) throw new Error('Telemetry request failed');
            const data = await response.json();
            const sensors = data.sensors || {};
            const vehicle = data.vehicle || {};
            if (typeof sensors.temperature === 'number') $('#temperature').textContent = sensors.temperature.toFixed(1);
            if (typeof sensors.humidity === 'number') $('#humidity').textContent = Math.round(sensors.humidity);
            if (typeof sensors.distance === 'number') {
                $('#distance').textContent = Math.round(sensors.distance);
                $('#distance-bar').style.width = `${Math.min(Math.max(sensors.distance, 0), 100)}%`;
            }
            if (typeof sensors.gas === 'number') $('#gas').textContent = Math.round(sensors.gas);
            if (typeof vehicle.battery === 'number') {
                $('#battery-value').textContent = Math.round(vehicle.battery);
                $('#battery-bar').style.width = `${vehicle.battery}%`;
            }
            if (typeof vehicle.signal === 'number') {
                $('#signal-value').textContent = Math.round(vehicle.signal);
                $('#signal-bar').style.width = `${vehicle.signal}%`;
            }
            $('#last-sync').textContent = 'just now';
        } catch (error) {
            showToast('Telemetry belum dapat diperbarui.');
        }
    }

    document.querySelectorAll('[data-command]').forEach((button) => {
        button.addEventListener('click', async () => {
            const command = button.dataset.command;
            try {
                const response = await fetch('api/control.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ command })
                });
                const result = await response.json();
                showToast(result.ok ? `Perintah ${command.replace('_', ' ')} dikirim.` : result.message);
            } catch (error) {
                showToast('Kontrol tidak dapat dikirim.');
            }
        });
    });

    const steering = $('#steering');
    steering.addEventListener('input', () => {
        $('#steering-value').textContent = `${steering.value}°`;
    });
    document.addEventListener('keydown', (event) => {
        const keyMap = { ArrowUp: 'forward', ArrowDown: 'backward', ArrowLeft: 'left', ArrowRight: 'right', ' ': 'stop' };
        if (keyMap[event.key]) {
            event.preventDefault();
            document.querySelector(`[data-command="${keyMap[event.key]}"]`)?.click();
        }
    });

    refreshTelemetry();
    setInterval(refreshTelemetry, 10000);
})();
