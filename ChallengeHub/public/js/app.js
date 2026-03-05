// ChallengeHub - JavaScript (AJAX Voting + Interactivity)

document.addEventListener('DOMContentLoaded', function () {

    // Helper: Show toast notification
    function showToast(message, type = 'success') {
        const toastEl = document.getElementById('ajaxToast');
        const toastBody = document.getElementById('ajaxToastBody');

        if (toastEl && toastBody) {
            toastBody.textContent = message;

            // Adjust colors based on type
            toastEl.className = `toast align-items-center text-bg-${type} border-0`;

            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    }

    // AJAX Voting
    const voteForms = document.querySelectorAll('.vote-form');
    voteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            const btn = form.querySelector('.vote-btn');
            const countSpan = btn.querySelector('.vote-count');

            fetch('index.php?action=vote', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    if (data.error) {
                        // Si non connecté ou erreur CSRF
                        if (data.error === 'Non connecté') {
                            window.location.href = 'index.php?action=login';
                        } else {
                            showToast(data.error, 'danger');
                        }
                        return;
                    }

                    // Mettre à jour le compteur
                    countSpan.textContent = data.count;

                    // Changer l'apparence du bouton
                    if (data.voted) {
                        btn.classList.remove('btn-outline-warning');
                        btn.classList.add('btn-warning');
                        showToast('Vote ajouté !', 'success');
                    } else {
                        btn.classList.remove('btn-warning');
                        btn.classList.add('btn-outline-warning');
                        showToast('Vote retiré !', 'info');
                    }

                    // Petite animation
                    btn.style.transform = 'scale(1.2)';
                    setTimeout(function () {
                        btn.style.transform = 'scale(1)';
                    }, 200);
                })
                .catch(function (err) {
                    console.error('Erreur de vote:', err);
                    showToast('Erreur de connexion', 'danger');
                });
        });
    });

    // AJAX Comments
    const commentForms = document.querySelectorAll('.comment-form');
    commentForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            const inputField = form.querySelector('input[name="content"]');
            const submitBtn = form.querySelector('button[type="submit"]');

            // Prevent multiple submissions
            submitBtn.disabled = true;

            fetch('index.php?action=add_comment', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    submitBtn.disabled = false;

                    if (data.error) {
                        if (data.error === 'Non connecté') {
                            window.location.href = 'index.php?action=login';
                        } else {
                            showToast(data.error, 'danger');
                        }
                        return;
                    }

                    // Afficher le commentaire
                    if (data.success) {
                        showToast(data.success, 'success');

                        // Trouver le container des commentaires
                        const submissionId = formData.get('submission_id');
                        let commentsContainer = document.querySelector(`#submission-${submissionId} .comments-list`);

                        // S'il n'existe pas, il faut le créer
                        if (!commentsContainer) {
                            const hr = document.querySelector(`#submission-${submissionId} hr`);
                            const title = document.createElement('h6');
                            title.innerHTML = '<i class="bi bi-chat-dots"></i> Commentaires';

                            commentsContainer = document.createElement('div');
                            commentsContainer.className = 'ms-3 comments-list';

                            hr.after(title);
                            title.after(commentsContainer);
                        }

                        // Créer le nouveau commentaire
                        const newComment = document.createElement('div');
                        newComment.className = 'border-start border-3 border-primary ps-3 mb-2';
                        newComment.innerHTML = `
                        <strong>${data.username}</strong>
                        <small class="text-muted">
                            &bull; ${data.date}
                        </small>
                        <p class="mb-0">${data.content}</p>
                    `;

                        commentsContainer.appendChild(newComment);

                        // Optionnel : Mettre à jour le compteur textuel si présent

                        // Réinitialiser le champ
                        inputField.value = '';
                    }
                })
                .catch(function (err) {
                    console.error('Erreur de commentaire:', err);
                    submitBtn.disabled = false;
                    showToast('Erreur de connexion', 'danger');
                });
        });
    });

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
