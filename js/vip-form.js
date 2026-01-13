// VIP Waitlist Form Handler
(function() {
    'use strict';

    const vipForm = document.getElementById('vip-form');
    const vipSubmitBtn = document.getElementById('vip-submit-btn');
    const vipSuccess = document.getElementById('vip-success');
    const vipError = document.getElementById('vip-error');
    const vipErrorText = document.getElementById('vip-error-text');

    if (vipForm) {
        vipForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Disable submit button
            vipSubmitBtn.disabled = true;
            vipSubmitBtn.innerHTML = '<span>Submitting...</span>';

            // Hide previous messages
            vipSuccess.classList.add('hidden');
            vipError.classList.add('hidden');

            // Get form data
            const formData = new FormData(vipForm);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                interest: formData.get('interest')
            };

            try {
                // Check if Supabase client is initialized
                if (!window.supabaseClient) {
                    throw new Error('Supabase client not initialized. Please refresh the page.');
                }

                // Save to Supabase
                const { data: insertData, error } = await window.supabaseClient
                    .from('vip_waitlist')
                    .insert([
                        {
                            name: data.name,
                            email: data.email,
                            interest: data.interest,
                            created_at: new Date().toISOString()
                        }
                    ]);

                if (error) {
                    throw error;
                }

                // Show success message
                vipSuccess.classList.remove('hidden');
                
                // Reset form
                vipForm.reset();

                // Reinitialize icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }

                // Track event (if analytics is set up)
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'vip_signup', {
                        'event_category': 'engagement',
                        'event_label': data.interest
                    });
                }

                // Hide success message after 5 seconds
                setTimeout(() => {
                    vipSuccess.classList.add('hidden');
                }, 5000);

            } catch (error) {
                console.error('Error:', error);
                vipErrorText.textContent = error.message || 'Something went wrong. Please try again.';
                vipError.classList.remove('hidden');

                // Hide error message after 5 seconds
                setTimeout(() => {
                    vipError.classList.add('hidden');
                }, 5000);
            } finally {
                // Re-enable submit button
                vipSubmitBtn.disabled = false;
                vipSubmitBtn.innerHTML = '<i data-lucide="send" class="w-5 h-5 icon-send"></i><span>Join VIP Waitlist</span>';
                
                // Reinitialize icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        });
    }

    // Collaborate Form Handler
    const collaborateForm = document.getElementById('collaborate-form');
    const collaborateSuccess = document.getElementById('collaborate-success');

    if (collaborateForm) {
        collaborateForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = collaborateForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Submitting...</span>';

            collaborateSuccess.classList.add('hidden');

            const formData = new FormData(collaborateForm);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                company: formData.get('company'),
                message: formData.get('message')
            };

            try {
                // Check if Supabase client is initialized
                if (!window.supabaseClient) {
                    throw new Error('Supabase client not initialized. Please refresh the page.');
                }

                // Save to Supabase
                const { data: insertData, error } = await window.supabaseClient
                    .from('contact_submissions')
                    .insert([
                        {
                            name: data.name,
                            email: data.email,
                            phone: data.phone,
                            company: data.company,
                            message: data.message,
                            created_at: new Date().toISOString()
                        }
                    ]);

                if (error) {
                    throw error;
                }

                collaborateSuccess.classList.remove('hidden');
                collaborateForm.reset();

                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }

                setTimeout(() => {
                    collaborateSuccess.classList.add('hidden');
                }, 5000);

            } catch (error) {
                console.error('Error:', error);
                alert(error.message || 'Something went wrong. Please try again later.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i data-lucide="send" class="w-5 h-5 collab-icon-send"></i><span>Request Consultation</span>';
                
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        });
    }

})();
