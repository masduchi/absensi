

// Hanya fungsi global yang benar-benar dibutuhkan
document.addEventListener('DOMContentLoaded', function() {
	// Logout functionality
	window.handleLogout = function() {
		if (confirm('Apakah Anda yakin ingin logout?')) {
			showAlert('Logout berhasil! Terima kasih telah menggunakan sistem.');
		}
	}
	// Alert function
	window.showAlert = function(message) {
		alert(message);
	}
	// File input change handler
	const fileInput = document.getElementById('file-input');
	if (fileInput) {
		fileInput.addEventListener('change', function(e) {
			if (e.target.files.length > 0) {
				const fileName = e.target.files[0].name;
				showAlert(`File "${fileName}" berhasil dipilih dan siap untuk diimpor!`);
			}
		});
	}
	// Initialize active menu
	const monitorMenu = document.querySelector('.menu-item[data-page="monitor"]');
	if (monitorMenu) monitorMenu.classList.add('bg-slate-700');
});
// File JavaScript global untuk aplikasi RFID
// Tambahkan kode JS umum di sini

// Login page JS
function togglePassword() {
	const passwordInput = document.getElementById('password');
	const passwordIcon = document.getElementById('password-icon');
	if (passwordInput && passwordIcon) {
		if (passwordInput.type === 'password') {
			passwordInput.type = 'text';
			passwordIcon.classList.remove('fa-eye');
			passwordIcon.classList.add('fa-eye-slash');
		} else {
			passwordInput.type = 'password';
			passwordIcon.classList.remove('fa-eye-slash');
			passwordIcon.classList.add('fa-eye');
		}
	}
}
function showForgotPassword() {
	alert('Fitur reset password akan segera tersedia. Silakan hubungi administrator untuk bantuan.');
}
function showRegister() {
	alert('Fitur registrasi akan segera tersedia. Silakan hubungi administrator untuk membuat akun baru.');
}
// Add input focus effects
document.addEventListener('DOMContentLoaded', function() {
	document.querySelectorAll('input').forEach(input => {
		input.addEventListener('focus', function() {
			this.parentElement.classList.add('ring-2', 'ring-blue-500');
		});
		input.addEventListener('blur', function() {
			this.parentElement.classList.remove('ring-2', 'ring-blue-500');
		});
	});
	// Auto-focus on username field when page loads
	var username = document.getElementById('username');
	if (username) username.focus();
});

// Laporan: tombol Tampilkan Semua
document.addEventListener('DOMContentLoaded', function() {
	var btnTampilkanSemua = document.getElementById('btnTampilkanSemua');
	var uidSelect = document.getElementById('uid');
	var formFilter = document.getElementById('formFilter');
	if (btnTampilkanSemua && uidSelect && formFilter) {
		btnTampilkanSemua.addEventListener('click', function() {
			uidSelect.value = '';
			formFilter.submit();
		});
	}
});

// Home page JS (modal, auto-refresh, fetch data)
function showLoginModal() {
	var modal = document.getElementById('loginModal');
	if (modal) {
		modal.classList.remove('hidden');
		document.body.style.overflow = 'hidden';
	}
}
function closeLoginModal() {
	var modal = document.getElementById('loginModal');
	if (modal) {
		modal.classList.add('hidden');
		document.body.style.overflow = 'auto';
	}
}
function handleLogin() {
	var modal = document.getElementById('loginModal');
	if (!modal) return;
	var button = modal.querySelector('button[onclick="handleLogin()"]');
	if (!button) return;
	button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
	button.disabled = true;
	setTimeout(function() {
		alert('Login berhasil! Selamat datang di dashboard RFID Attendance.');
		closeLoginModal();
		button.innerHTML = '<i class="fas fa-sign-in-alt mr-2"></i>Login';
		button.disabled = false;
	}, 2000);
}
// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
	var loginModal = document.getElementById('loginModal');
	if (loginModal) {
		loginModal.addEventListener('click', function(e) {
			if (e.target === this) {
				closeLoginModal();
			}
		});
	}
});
// Close modal with Escape key
document.addEventListener('keydown', function(e) {
	if (e.key === 'Escape') {
		closeLoginModal();
	}
});
// Auto-refresh activity (simulate real-time updates)
setInterval(function() {
	// This would typically fetch new data from server
	console.log('Refreshing activity data...');
}, 30000); // Refresh every 30 seconds
// Real-time fetch absensi
function loadData() {
	var dataDiv = document.getElementById("data");
	if (!dataDiv) return;
	fetch("/rfid/public/index.php?url=monitor/data")
		.then(function(response) { return response.text(); })
		.then(function(data) { dataDiv.innerHTML = data; })
		.catch(function() { dataDiv.innerHTML = "Gagal memuat data!"; });
}
if (document.getElementById("data")) {
	loadData();
	setInterval(loadData, 3000);
}
// Add keyboard shortcuts
document.addEventListener('keydown', function(e) {
	// Enter key to submit form
	if (e.key === 'Enter' && (e.target.id === 'username' || e.target.id === 'password')) {
		var form = document.querySelector('form');
		if (form) form.dispatchEvent(new Event('submit'));
	}
});

// Otomatis isi nisn, kelas, dan nama saat user dipilih atau saat halaman dibuka (Absensi Manual)
document.addEventListener('DOMContentLoaded', function() {
	var select = document.getElementById('uidSelect');
	var nisnInput = document.getElementById('nisnInput');
	var nisnHidden = document.getElementById('nisnHidden');
	var kelasInput = document.getElementById('kelasInput');
	function updateFields() {
		var opt = select && select.options[select.selectedIndex];
		if (!opt) return;
		var nisn = opt.getAttribute('data-nisn') || '';
		nisnInput && (nisnInput.value = nisn);
		nisnHidden && (nisnHidden.value = nisn);
		kelasInput && (kelasInput.value = opt.getAttribute('data-kelas') || '');
	}
	if (select) {
		select.addEventListener('change', updateFields);
		setTimeout(function() {
			if (select.selectedIndex <= 0 && select.options.length > 1) {
				select.selectedIndex = 1;
			}
			updateFields();
		}, 10);
	}
});
