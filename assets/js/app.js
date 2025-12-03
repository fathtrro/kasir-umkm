// Shared app JS: auth check, logout, helpers
(function(){
    // Run auth check on pages except login
    if (!location.pathname.endsWith('/login.html') && !location.pathname.endsWith('login.html')) {
        checkAuth();
    }

    document.addEventListener('DOMContentLoaded', () => {
        // attach logout button if present
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) logoutBtn.addEventListener('click', (e)=>{ e.preventDefault(); logout(); });
    });

    async function checkAuth(){
        try{
            const r = await fetch('api/auth.php?check=1', { credentials: 'same-origin' });
            if (!r.ok) return location.href = 'login.html';
            const d = await r.json();
            if (!d.authenticated) location.href = 'login.html';
            else if (d.user) {
                // simpan data user ke localStorage
                localStorage.setItem('appUser', JSON.stringify(d.user));
            }
        }catch(e){
            console.error('Auth check failed', e);
            location.href = 'login.html';
        }
    }

    async function logout(){
        try{
            await fetch('api/auth.php', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ action: 'logout' })
            });
        }catch(e){ console.warn('Logout failed', e); }
        // clear user data
        localStorage.removeItem('appUser');
        location.href = 'login.html';
    }

    // helpers exported to window
    window.formatNumber = function(num){ 
        return new Intl.NumberFormat('id-ID').format(num); 
    };
    
    window.showNotification = function(message, type='success'){
        const notification = document.getElementById('notification');
        const text = document.getElementById('notificationText');
        if (!notification || !text) return;
        text.textContent = message;
        notification.className = `notification ${type} show`;
        setTimeout(()=>{ notification.classList.remove('show'); }, 3000);
    };

    // Get current user data from localStorage
    window.getCurrentUser = function(){
        const user = localStorage.getItem('appUser');
        return user ? JSON.parse(user) : null;
    };
})();
