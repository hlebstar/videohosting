document.getElementById('reg-form').addEventListener('submit', async function (e) {
    e.preventDefault();

    document.querySelectorAll('.f-err').forEach(el => el.textContent = '');

    const body = {
        login: document.getElementById('login').value.trim(),
        email: document.getElementById('email').value.trim(),
        pass:  document.getElementById('pass').value,
        pass2: document.getElementById('pass2').value
    };

    try {
        const res = await fetch('../api/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
           credentials: 'same-origin',
            body: JSON.stringify(body)
        });
        const data = await res.json();

        if (data.errors) {
            for (const [key, msg] of Object.entries(data.errors)) {
                const el = document.getElementById('err-' + key);
                if (el) el.textContent = msg;
            }
            return;
        }

        if (data.error) {
            alert(data.error);
            return;
        }

        if (data.ok) {
            window.location.href = 'my-videos.php';
        }
    } catch (err) {
        alert('Ошибка сети');
    }
});