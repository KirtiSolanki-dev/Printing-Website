document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contactForm");
    if (!form) return;

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const phone = document.getElementById("phone").value.trim();
        const email = document.getElementById("email").value.trim();

        if (!/^[6-9]\d{9}$/.test(phone)) {
            alert("Please enter a valid 10-digit mobile number.");
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        const formData = new FormData(form);

        try {
            const response = await fetch("contact/submit", {
                method: "POST",
                body: formData
            });

            const result = (await response.text()).trim();

            if (response.ok && result === "success") {
                form.innerHTML = `
                    <div class="success-message">
                        <i class="fa-solid fa-circle-check"></i>
                        <h3>Message Sent Successfully</h3>
                        <p>Thank you! Your enquiry has been submitted successfully.</p>
                    </div>
                `;
            } else {
                alert(result || "Something went wrong. Please try again.");
            }
        } catch (error) {
            alert("Unable to submit right now. Please try again later.");
        }
    });
});
