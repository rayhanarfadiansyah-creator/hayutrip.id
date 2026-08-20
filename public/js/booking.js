document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('booking-form');
    
    form.addEventListener('submit', function(event) {
        event.preventDefault();
            window.location.href = 'booking2.html';
        }, 1000);
        fetch('/submit-booking', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data),
        })
        .then(response => response.json())
        .then(result => {
            localStorage.setItem('bookingData', JSON.stringify(data));
            setTimeout(function() {
                window.location.href = 'booking2.html';
            }, 1000);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    });

