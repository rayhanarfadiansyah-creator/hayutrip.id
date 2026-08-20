document.addEventListener('DOMContentLoaded', function() {
        const bookingData = localStorage.getItem('bookingData');
        const detailsDiv = document.getElementById('booking-details');
            
        if (bookingData) {
            const data = JSON.parse(bookingData);
            detailsDiv.innerHTML = `
                <h3>Detail Booking Anda:</h3>
                    <ul>
                        <li><strong>Nama Lengkap:</strong> ${data['Full Name']}</li>
                        <li><strong>Email:</strong> ${data.Email}</li>
                        <li><strong>Nomor Telepon:</strong> ${data['Phone Number']}</li>
                        <li><strong>Destinasi:</strong> ${data['Select Destination']}</li>
                        <li><strong>Tanggal Keberangkatan:</strong> ${data['Departure Date']}</li>
                        <li><strong>Jumlah Orang:</strong> ${data['Number of People']}</li>
                        ${data['Additional Notes'] ? `<li><strong>Catatan Tambahan:</strong> ${data['Additional Notes']}</li>` : ''}
                    </ul>
                `;
            } else {
                detailsDiv.innerHTML = '<p>Tidak ada detail booking ditemukan. Silakan coba booking lagi.</p>';
            }
        });