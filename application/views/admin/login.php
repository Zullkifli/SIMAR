<style>
        .footer {
    position: absolute;
    bottom: 10px;
    width: 100%;
    text-align: center;
    color: #fff;
    background: linear-gradient(135deg, #16b3ab, #d2dc03);
    padding: 10px 0;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    font-family: 'Arial', sans-serif;
    }

    .footer p {
        margin: 0;
        font-size: 1rem;
        letter-spacing: 0.5px;
        animation: fadeIn 3s ease-in-out;
    }

    @keyframes fadeIn {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }

    .maskot {
    position: fixed;
    bottom: 65px;
    right: 20px;
    width: 100px; /* Sesuaikan ukuran sesuai kebutuhan Anda */
    height: auto;
    z-index: 1000; /* Pastikan maskot berada di atas elemen lain */
    animation: bounce 2s infinite;
    }

    /* @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-30px);
        }
        60% {
            transform: translateY(-15px);
        }
    } */

</style>

<div class="container">
    <div class="row">
        <div class="col-lg-5 col-md-12 mx-auto">
            <div class="card rounded shadow shadow-sm">
                <div class="card header bg-transparent text-center">
                <h3 class="mt-1 mb-1 sidebar-text">Pelaporan INM dan HAIs</h3>
                    <h4 class="sidebar-text">Login</h4>
                </div>
                <?php if ($this->session->flashdata('pesan')=='gagal'): ?>
                    <div class="alert alert-failed mb-3" role="alert">
                        Username atau Password Salah!
                    </div>
                <?php endif ?>
                <div class="card-body" style="width: 100%;">
                    <form class="form" role="form" autocomplete="off" id="formLogin" novalidate="" method="POST" action="<?= base_url('admin/login') ?>">
                        <div class="form-group">
                            <label for="uname">Username</label>
                            <input type="text" class="form-control form-control-lg rounded-0" name="uname" id="uname" required >
                            <div class="invalid-feedback">Username tidak boleh kosong</div>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control form-control-lg rounded-0" id="pwd" name="pwd" required>
                            <div class="invalid-feedback">Silahkan memasukkan password terlebih dahulu</div>
                        </div>
                        <div class="justify-content-center text-center">
                            <button type="submit" name="submit" class="btn btn-success bg-btn btn-lg mt-3 mb-2 " id="btnLogin">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    <marquee>
        <p>Pelaporan data yang diisikan pada Sistem Informasi ini adalah benar dan Rumah Sakit bertanggung jawab atas data tersebut. Waktu penginputan data bulanan, terhitung sejak tanggal 11 sampai tanggal 10 bulan berikutnya.</p>
    </marquee>
    <!-- <img src="<?php echo base_url('asset/images/maskot.png'); ?>" class="maskot" alt="Maskot"> -->
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert/dist/sweetalert.min.js"></script>

<script type="text/javascript">
    <?php if ($this->session->flashdata('pesan') == "pwd"): ?>
		swal({
			title: "Warning",
			text: "Password Anda merupakan Password Default User. Silahkan klik tombol dibawah untuk membuat Password Baru.",
			type: "warning",
			showCancelButton: false,
			confirmButtonText: "OK"
      	}, function() {
            window.location.href = 'https://mutufasyankes.kemkes.go.id/user/profile_user/';
        })
	<?php endif ?>

	$("#btnLogin").click(function(event) {
		//Fetch form to apply custom Bootstrap validation
    	var form = $("#formLogin")

    	if (form[0].checkValidity() === false) {
			event.preventDefault()
			event.stopPropagation()
		}
		
		form.addClass('was-validated');
	});
</script>