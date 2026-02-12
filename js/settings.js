class SettingsManager {
    constructor() {
        this.settings = {};
        this.currentTab = 'notifications';
        this.initialize();
    }

    initialize() {
        this.loadSettings();
        this.bindEvents();
        this.initializeTheme();
    }

    async loadSettings() {
        try {
            const response = await fetch('../model/profile/get-settings.php');
            const data = await response.json();
            
            if (data.success) {
                this.settings = data.settings;
                this.populateForm(data);
                this.updateUI();
            } else {
                this.showNotification(data.error || 'Erreur de chargement', 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur de connexion', 'error');
        }
    }

    populateForm(data) {
        // Remplir le formulaire avec les données
        Object.keys(this.settings).forEach(key => {
            const element = $(`[name="${key}"]`);
            if (element.length) {
                const value = this.settings[key];
                
                if (element.attr('type') === 'checkbox') {
                    element.prop('checked', Boolean(value));
                } else if (element.attr('type') === 'radio') {
                    $(`[name="${key}"][value="${value}"]`).prop('checked', true);
                } else {
                    element.val(value);
                }
            }
        });

        // Mettre à jour les sessions actives
        this.updateActiveSessions(data.sessions || []);
        
        // Mettre à jour l'historique
        this.updateHistory(data.history || []);
        
        // Mettre à jour le statut de suppression
        if (data.accountDeletion?.requested) {
            this.updateDeletionStatus(data.accountDeletion);
        }
    }

    updateActiveSessions(sessions) {
        const container = $('#activeSessionsContainer');
        if (!container.length) return;

        if (sessions.length === 0) {
            container.html('<p class="text-gray-500 text-center py-4">Aucune session active</p>');
            return;
        }

        const html = sessions.map(session => `
            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg mb-2">
                <div class="flex-1">
                    <div class="flex items-center space-x-2">
                        <span class="font-medium ${session.is_current ? 'text-primary-600' : 'text-gray-700 dark:text-gray-300'}">
                            ${this.parseUserAgent(session.user_agent)}
                        </span>
                        ${session.is_current ? 
                            '<span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Actuelle</span>' : 
                            ''
                        }
                    </div>
                    <div class="text-sm text-gray-500 mt-1">
                        <span class="mr-3">${session.ip_address}</span>
                        <span>Dernière activité: ${session.last_activity}</span>
                    </div>
                </div>
                ${!session.is_current ? 
                    `<button class="terminate-session-btn text-red-600 hover:text-red-800" 
                            data-session-id="${session.session_id}">
                        <i class="fas fa-times"></i>
                    </button>` : 
                    ''
                }
            </div>
        `).join('');

        container.html(html);
    }

    updateHistory(history) {
        const container = $('#settingsHistory');
        if (!container.length) return;

        if (history.length === 0) {
            container.html('<p class="text-gray-500 text-center py-4">Aucun historique</p>');
            return;
        }

        const html = history.map(item => `
            <div class="p-3 border-b border-gray-100 dark:border-gray-700 last:border-b-0">
                <div class="flex justify-between">
                    <span class="font-medium">${this.formatSettingName(item.setting_name)}</span>
                    <span class="text-sm text-gray-500">${item.changed_at_formatted}</span>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    <span class="line-through">${item.old_value || 'Non défini'}</span> 
                    → 
                    <span class="text-primary-600">${item.new_value || 'Non défini'}</span>
                </div>
            </div>
        `).join('');

        container.html(html);
    }

    updateDeletionStatus(deletionData) {
        const container = $('#accountDeletionStatus');
        if (!container.length) return;

        const deleteDate = new Date(deletionData.scheduled);
        const formattedDate = deleteDate.toLocaleDateString('fr-FR', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        container.html(`
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 text-red-700 dark:text-red-300">
                            <i class="fas fa-calendar-times"></i>
                            <span class="font-semibold">Suppression programmée</span>
                        </div>
                        <p class="text-sm text-red-600 dark:text-red-400 mt-1">
                            Votre compte sera supprimé le ${formattedDate}
                        </p>
                    </div>
                    <button id="cancelDeletionBtn" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                        Annuler
                    </button>
                </div>
            </div>
        `);
    }

    parseUserAgent(userAgent) {
        if (!userAgent) return 'Appareil inconnu';
        
        if (userAgent.includes('Mobile')) {
            if (userAgent.includes('iPhone')) return 'iPhone';
            if (userAgent.includes('Android')) return 'Téléphone Android';
            return 'Mobile';
        }
        
        if (userAgent.includes('Windows')) return 'Windows';
        if (userAgent.includes('Mac')) return 'Mac';
        if (userAgent.includes('Linux')) return 'Linux';
        
        return 'Ordinateur';
    }

    formatSettingName(settingName) {
        const names = {
            'notification_email': 'Notifications email',
            'theme': 'Thème',
            'language': 'Langue',
            'timezone': 'Fuseau horaire'
        };
        
        return names[settingName] || settingName.replace(/_/g, ' ');
    }

    bindEvents() {
        // Gestion des onglets
        $('.settings-tab').on('click', (e) => {
            const tab = $(e.currentTarget).data('tab');
            this.switchTab(tab);
        });

        // Sauvegarde automatique
        $('.settings-content input, .settings-content select').on('change', (e) => {
            this.saveSettings();
        });

        // Bouton Enregistrer
        $('.save-settings-btn').on('click', () => {
            this.saveSettings();
        });

        // Bouton Réinitialiser
        $('.reset-settings-btn').on('click', () => {
            this.resetToDefaults();
        });

        // Gestion des sessions
        $(document).on('click', '.terminate-session-btn', (e) => {
            const sessionId = $(e.currentTarget).data('session-id');
            this.terminateSession(sessionId);
        });

        // Terminer toutes les sessions
        $('#terminateAllSessions').on('click', () => {
            this.terminateAllSessions();
        });

        // Changement de mot de passe
        $('#changePasswordBtn').on('click', () => {
            this.changePassword();
        });

        // Export des données
        $('#exportDataBtn').on('click', () => {
            this.exportData();
        });

        // Désactiver le compte
        $('#deactivateAccountBtn').on('click', () => {
            this.deactivateAccount();
        });

        // Supprimer le compte
        $('#deleteAccountBtn').on('click', () => {
            this.requestAccountDeletion();
        });

        // Annuler la suppression
        $(document).on('click', '#cancelDeletionBtn', () => {
            this.cancelAccountDeletion();
        });

        // Prévisualisation du thème
        $('input[name="theme"]').on('change', (e) => {
            this.previewTheme($(e.currentTarget).val());
        });
    }

    switchTab(tab) {
        this.currentTab = tab;
        
        // Mettre à jour la navigation
        $('.settings-tab').removeClass('active');
        $(`.settings-tab[data-tab="${tab}"]`).addClass('active');
        
        // Mettre à jour le contenu
        $('.settings-content').removeClass('active');
        $(`#${tab}-tab`).addClass('active');
        
        // Charger les données spécifiques à l'onglet si nécessaire
        if (tab === 'sessions') {
            this.loadActiveSessions();
        }
    }

    async saveSettings() {
        const category = this.currentTab;
        const settings = {};
        
        // Récupérer les valeurs du formulaire actuel
        $(`#${category}-tab input, #${category}-tab select`).each((index, element) => {
            const $el = $(element);
            const name = $el.attr('name');
            
            if (name) {
                if ($el.attr('type') === 'checkbox') {
                    settings[name] = $el.is(':checked');
                } else if ($el.attr('type') === 'radio') {
                    if ($el.is(':checked')) {
                        settings[name] = $el.val();
                    }
                } else {
                    settings[name] = $el.val();
                }
            }
        });
        
        try {
            const response = await fetch('../model/profile/save-settings.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ category, settings })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Paramètres sauvegardés', 'success');
                
                // Mettre à jour les paramètres en mémoire
                Object.assign(this.settings, settings);
                
                // Appliquer les changements immédiats
                this.applySettings();
            } else {
                this.showNotification(data.error, 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur de sauvegarde', 'error');
        }
    }

    applySettings() {
        // Appliquer le thème
        if (this.settings.theme) {
            this.applyTheme(this.settings.theme);
        }
        
        // Appliquer la taille de police
        if (this.settings.font_size) {
            this.applyFontSize(this.settings.font_size);
        }
        
        // Appliquer le mode contraste élevé
        if (this.settings.high_contrast_mode) {
            $('body').toggleClass('high-contrast', this.settings.high_contrast_mode);
        }
        
        // Réduire les animations si demandé
        if (this.settings.reduce_animations) {
            $('body').addClass('reduce-motion');
        }
    }

    applyTheme(theme) {
        $('body').removeClass('theme-1 theme-2 theme-3 theme-4');
        $('body').addClass(`theme-${theme}`);
        localStorage.setItem('theme', theme);
    }

    applyFontSize(size) {
        const sizes = {
            'small': '14px',
            'medium': '16px',
            'large': '18px'
        };
        
        $('html').css('font-size', sizes[size] || '16px');
    }

    previewTheme(theme) {
        const preview = $('.theme-preview');
        if (preview.length) {
            preview.removeClass('theme-1 theme-2 theme-3 theme-4');
            preview.addClass(`theme-${theme}`);
        }
    }

    initializeTheme() {
        // Vérifier le thème dans localStorage ou préférences système
        const savedTheme = localStorage.getItem('theme') || this.settings.theme || '1';
        this.applyTheme(savedTheme);
        
        // Mettre à jour le radio button
        $(`input[name="theme"][value="${savedTheme}"]`).prop('checked', true);
    }

    async loadActiveSessions() {
        try {
            const response = await fetch('../model/profile/manage-sessions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ action: 'list' })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.updateActiveSessions(data.sessions);
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    }

    async terminateSession(sessionId) {
        if (!confirm('Terminer cette session ?')) return;
        
        try {
            const response = await fetch('../model/profile/manage-sessions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ 
                    action: 'terminate',
                    session_id: sessionId 
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Session terminée', 'success');
                this.loadActiveSessions();
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur', 'error');
        }
    }

    async terminateAllSessions() {
        if (!confirm('Terminer toutes les autres sessions ? Vous serez déconnecté sur tous les autres appareils.')) return;
        
        try {
            const response = await fetch('../model/profile/manage-sessions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ action: 'terminate_all' })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Sessions terminées', 'success');
                this.loadActiveSessions();
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur', 'error');
        }
    }

    async changePassword() {
        const currentPassword = $('#currentPassword').val();
        const newPassword = $('#newPassword').val();
        const confirmPassword = $('#confirmPassword').val();
        
        if (!currentPassword || !newPassword || !confirmPassword) {
            this.showNotification('Veuillez remplir tous les champs', 'error');
            return;
        }
        
        if (newPassword !== confirmPassword) {
            this.showNotification('Les mots de passe ne correspondent pas', 'error');
            return;
        }
        
        if (newPassword.length < 8) {
            this.showNotification('Le mot de passe doit contenir au moins 8 caractères', 'error');
            return;
        }
        
        try {
            const response = await fetch('../model/profile/update-password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Mot de passe changé avec succès', 'success');
                $('#currentPassword, #newPassword, #confirmPassword').val('');
            } else {
                this.showNotification(data.error, 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur de connexion', 'error');
        }
    }

    async exportData() {
        if (!confirm('Générer un export de vos données ? Cela peut prendre quelques secondes.')) return;
        
        try {
            const response = await fetch('../model/profile/account-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ action: 'export_data' })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Télécharger le fichier
                window.location.href = data.download_url;
                this.showNotification('Export généré', 'success');
            } else {
                this.showNotification(data.error, 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur lors de l\'export', 'error');
        }
    }

    async deactivateAccount() {
        if (!confirm('Désactiver votre compte ? Votre profil sera masqué mais vos données seront conservées.')) return;
        
        try {
            const response = await fetch('../model/profile/account-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ action: 'deactivate' })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Compte désactivé', 'success');
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 2000);
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur', 'error');
        }
    }

    async requestAccountDeletion() {
        if (!confirm('SUPPRESSION DÉFINITIVE\n\nVotre compte et toutes vos données seront définitivement supprimés dans 30 jours.\nCette action est irréversible.\n\nConfirmez-vous la suppression ?')) return;
        
        try {
            const response = await fetch('../model/profile/account-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ action: 'request_deletion' })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Suppression programmée', 'success');
                this.updateDeletionStatus({
                    requested: true,
                    scheduled: data.delete_date
                });
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur', 'error');
        }
    }

    async cancelAccountDeletion() {
        if (!confirm('Annuler la suppression programmée ?')) return;
        
        try {
            const response = await fetch('../model/profile/account-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ action: 'cancel_deletion' })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Suppression annulée', 'success');
                $('#accountDeletionStatus').empty();
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur', 'error');
        }
    }

    resetToDefaults() {
        if (!confirm('Réinitialiser tous les paramètres aux valeurs par défaut ?')) return;
        
        // Réinitialiser les valeurs par défaut
        const defaults = {
            'notification_email': true,
            'notification_sms': false,
            'notification_push': true,
            'notification_sounds': true,
            'notification_browser': false,
            'notification_frequency': 'immédiat',
            'public_profile': true,
            'email_visible': false,
            'phone_visible': false,
            'donnees_partagees': true,
            'donnees_anonymisees': true,
            'academic_research_consent': false,
            'theme': '1',
            'avis': true,
            'song': true,
            'language': 'fr',
            'timezone': 'Europe/Paris',
            'date_format': 'DD/MM/YYYY',
            'time_format': '24h',
            'compact_mode': false,
            'reduce_animations': false,
            'high_contrast_mode': false,
            'font_size': 'medium',
            'hide_online_status': false,
            'show_sessions_active': true,
            'show_sessions_completed': true,
            'show_sessions_upcoming': true,
            'show_notifications_badge': true,
            'show_activity_stats': true,
            'auto_archive_completed': true,
            'session_reminder_hours': 24,
            'email_digest_frequency': 'weekly',
            'two_factor_enabled': false,
            'two_factor_method': 'email'
        };
        
        // Mettre à jour le formulaire
        Object.keys(defaults).forEach(key => {
            const element = $(`[name="${key}"]`);
            if (element.length) {
                const value = defaults[key];
                
                if (element.attr('type') === 'checkbox') {
                    element.prop('checked', value);
                } else if (element.attr('type') === 'radio') {
                    $(`[name="${key}"][value="${value}"]`).prop('checked', true);
                } else {
                    element.val(value);
                }
            }
        });
        
        this.showNotification('Paramètres réinitialisés', 'info');
        
        // Sauvegarder
        setTimeout(() => this.saveSettings(), 500);
    }

    showNotification(message, type = 'info') {
        const types = {
            'success': 'bg-green-500',
            'error': 'bg-red-500',
            'warning': 'bg-yellow-500',
            'info': 'bg-blue-500'
        };
        
        const icon = {
            'success': 'fa-check-circle',
            'error': 'fa-exclamation-circle',
            'warning': 'fa-exclamation-triangle',
            'info': 'fa-info-circle'
        }[type];
        
        const notification = $(`
            <div class="fixed top-4 right-4 ${types[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-in">
                <div class="flex items-center space-x-3">
                    <i class="fas ${icon}"></i>
                    <span>${message}</span>
                </div>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.addClass('animate-slide-out');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
}

// Initialiser quand le document est prêt
$(document).ready(() => {
    window.settingsManager = new SettingsManager();
});