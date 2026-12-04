document.getElementById('login-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    document.querySelectorAll('.f-err').forEach(el => el.textContent = '');

    const body = {
        login: document.getElementById('login').value.trim(),
        pass:  document.getElementById('pass').value
    };

    try {
        const res = await fetch('../api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',  // важно для сессии
            body: JSON.stringify(body)
        });
        const data = await res.json();

        if (data.error) {
            document.getElementById('err-pass').textContent = data.error;
            return;
        }

        if (data.ok) {
            if (data.user.role === 'admin') {
                window.location.href = 'admin.php';
            } else {
                window.location.href = 'my-videos.php';
            }
        }
    } catch (err) {
        alert('Ошибка сети');
    }
});