// Contact form submission
const contactForm = document.getElementById('contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Get form data
        const formData = {
            name: document.getElementById('contact-name').value,
            email: document.getElementById('contact-email').value,
            phone: document.getElementById('contact-phone').value,
            subject: document.getElementById('contact-subject').value,
            message: document.getElementById('contact-message').value
        };

        console.log('Form submitted:', formData);
        alert('Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
        this.reset();
    });
}

// FAQ accordion
const faqQuestions = document.querySelectorAll('.contact-faq-question');
if (faqQuestions.length > 0) {
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');

            // Close all items
            document.querySelectorAll('.contact-faq-item').forEach(faqItem => {
                faqItem.classList.remove('active');
            });

            // Open current item if it wasn't active
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
}

// Add focus effect for inputs
const contactInputs = document.querySelectorAll('.contact-form-input, .contact-form-textarea');
if (contactInputs.length > 0) {
    contactInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });

    // Add CSS for focused state
    const style = document.createElement('style');
    style.textContent = `
        .contact-form-group.focused .contact-form-label {
            color: var(--primary-color);
        }
    `;
    document.head.appendChild(style);
}
