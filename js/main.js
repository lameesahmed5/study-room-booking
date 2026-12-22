function showErrors(errors) {
    const list = document.getElementById('errors');
    list.innerHTML = '';
    for (let i = 0; i < errors.length; i++) {
        const li = document.createElement('li');
        li.textContent = errors[i];
        list.appendChild(li);
    }
}

const registerForm = document.getElementById('register-form');
if (registerForm) {
    registerForm.addEventListener('submit', function (event) {
        const errors = [];

        if (document.getElementById('full_name').value.trim() === '') {
            errors.push('الاسم الكامل مطلوب.');
        }
        if (!document.getElementById('email').value.includes('@')) {
            errors.push('البريد الإلكتروني غير صحيح.');
        }
        if (document.getElementById('password').value.length < 8) {
            errors.push('كلمة المرور يجب أن تكون 8 أحرف على الأقل.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            showErrors(errors);
        }
    });
}

const loginForm = document.getElementById('login-form');
if (loginForm) {
    loginForm.addEventListener('submit', function (event) {
        const errors = [];

        if (document.getElementById('email').value.trim() === '') {
            errors.push('البريد الإلكتروني مطلوب.');
        }
        if (document.getElementById('password').value === '') {
            errors.push('كلمة المرور مطلوبة.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            showErrors(errors);
        }
    });
}

const bookForm = document.getElementById('book-form');
if (bookForm) {
    const roomSelect = document.getElementById('room_id');
    const dateInput = document.getElementById('booking_date');
    const slotsBox = document.getElementById('slots');

    function loadSlots() {
        if (roomSelect.value === '' || dateInput.value === '') {
            return;
        }

        fetch('api/slots.php?room_id=' + roomSelect.value + '&date=' + dateInput.value)
            .then(response => response.json())
            .then(data => {
                slotsBox.innerHTML = '';

                if (!data.success) {
                    slotsBox.textContent = data.message;
                    return;
                }

                for (const slot of data.slots) {
                    const label = document.createElement('label');
                    label.className = 'slot';

                    if (slot.available) {
                        label.innerHTML = '<input type="radio" name="start_time" value="' + slot.time + '"> ' + slot.time;
                    } else {
                        label.innerHTML = '<input type="radio" disabled> ' + slot.time + ' (محجوزة)';
                        label.classList.add('booked');
                    }

                    slotsBox.appendChild(label);
                }
            });
    }

    roomSelect.addEventListener('change', loadSlots);
    dateInput.addEventListener('change', loadSlots);

    bookForm.addEventListener('submit', function (event) {
        if (bookForm.querySelector('input[name="start_time"]:checked') === null) {
            event.preventDefault();
            alert('يرجى اختيار القاعة والتاريخ والساعة.');
        }
    });
}

const cancelButtons = document.querySelectorAll('.cancel-btn');
for (const button of cancelButtons) {
    button.addEventListener('click', function () {
        if (!confirm('هل أنت متأكد من إلغاء هذا الحجز؟')) {
            return;
        }

        const formData = new FormData();
        formData.append('id', button.dataset.id);

        fetch('api/cancel.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.closest('tr').remove();
                } else {
                    alert('تعذّر إلغاء الحجز.');
                }
            });
    });
}
