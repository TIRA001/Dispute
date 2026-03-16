document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('disputeForm');
    const messageBox = document.getElementById('message');

    if (!form) return; // safety check

    form.addEventListener('submit', async function(e) {
        e.preventDefault(); // stop normal submit

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                messageBox.textContent = "✅ Thank you! Your complaint has been sent successfully.";
                messageBox.style.display = "block";
                messageBox.style.color = "#155724"; // green
                form.reset();
            } else {
                messageBox.textContent = "❌ Failed to send complaint. Please try again.";
                messageBox.style.display = "block";
                messageBox.style.color = "#721c24"; // red
            }
        } catch (error) {
            messageBox.textContent = "❌ Error sending complaint. Please check your internet.";
            messageBox.style.display = "block";
            messageBox.style.color = "#721c24"; // red
        }
    });
});