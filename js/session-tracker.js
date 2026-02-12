class SessionTracker {
    constructor() {
        this.sessionId = this.getSessionId();
        this.userId = window.userId || null;
        this.initialize();
    }

    getSessionId() {
        let sessionId = localStorage.getItem('studybuddy_session_id');
        if (!sessionId) {
            sessionId = 'sess_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            localStorage.setItem('studybuddy_session_id', sessionId);
        }
        return sessionId;
    }

    async initialize() {
        if (!this.userId) return;
        
        await this.registerSession();
        this.startActivityTracking();
        this.setupVisibilityTracking();
    }

    async registerSession() {
        try {
            const response = await fetch('../model/profile/register-session.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    session_id: this.sessionId,
                    user_agent: navigator.userAgent,
                    is_current: true
                })
            });
            
            console.log('Session registered:', response.ok);
        } catch (error) {
            console.error('Session registration error:', error);
        }
    }

    startActivityTracking() {
        // Mettre à jour l'activité toutes les 30 secondes
        setInterval(() => {
            this.updateActivity();
        }, 30000);

        // Écouter les événements utilisateur
        ['mousemove', 'keydown', 'click', 'scroll'].forEach(event => {
            document.addEventListener(event, () => {
                this.updateActivity();
            }, { passive: true });
        });
    }

    async updateActivity() {
        try {
            await fetch('../model/profile/update-session.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    session_id: this.sessionId
                })
            });
        } catch (error) {
            console.error('Activity update error:', error);
        }
    }

    setupVisibilityTracking() {
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                console.log('Page cachée');
            } else {
                this.updateActivity();
            }
        });
    }

    async terminateSession() {
        try {
            await fetch('../model/profile/terminate-session.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    session_id: this.sessionId
                })
            });
            
            localStorage.removeItem('studybuddy_session_id');
        } catch (error) {
            console.error('Session termination error:', error);
        }
    }
}

// Initialiser quand la page est chargée
document.addEventListener('DOMContentLoaded', () => {
    window.sessionTracker = new SessionTracker();
});

// Nettoyer à la fermeture de la page
window.addEventListener('beforeunload', () => {
    if (window.sessionTracker) {
        // Note: fetch ne fonctionne pas toujours sur beforeunload
        // On peut utiliser sendBeacon à la place
        const data = new Blob([JSON.stringify({
            session_id: window.sessionTracker.sessionId
        })], { type: 'application/json' });
        
        navigator.sendBeacon('../model/profile/update-session.php', data);
    }
});