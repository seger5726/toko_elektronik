<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Toko Elektronik</title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css');?>" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">

</head>

<body style="
background:#e5e7eb;
">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="card border-0 my-5"
                    style="
                    background:#93c5fd;
                    border-radius:25px;
                    box-shadow:0 20px 40px rgba(0,0,0,0.15);
                ">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center mb-4">  
                                        <div style="
                                            width:220px;
                                            height:220px;
                                            background:white;
                                            border-radius:50%;
                                            margin:auto;
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            box-shadow:0 5px 15px rgba(0,0,0,0.1);
                                        ">

                                            <img src="<?= base_url('assets/img/logo.png'); ?>"
                                                style="width:150px;">

                                        </div>

                                    </div>
                            
                                    <?php if($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger">
                                            <?= $this->session->flashdata('error'); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if($this->session->flashdata('info')): ?>
                                        <div class="alert alert-info">
                                            <?= $this->session->flashdata('info'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <form class="user" method="post" action="<?= site_url('login/proses');?>">
                                        <div class="form-group">

                                            <div style="position:relative;">

                                                <i class="fas fa-user"
                                                style="
                                                position:absolute;
                                                left:20px;
                                                top:20px;
                                                color:#2563eb;
                                                z-index:10;
                                                ">
                                                </i>

                                                <input type="text"
                                                    name="username"
                                                    class="form-control"
                                                    placeholder="Username"
                                                    required
                                                    style="
                                                    height:55px;
                                                    border-radius:50px;
                                                    padding-left:50px;
                                                    border:none;
                                                    width:100%;
                                                    ">
                                            </div>

                                        </div>    

                                        <div class="form-group">

                                            <div style="position:relative;">

                                                <i class="fas fa-lock"
                                                style="
                                                position:absolute;
                                                left:20px;
                                                top:20px;
                                                color:#2563eb;
                                                z-index:10;
                                                ">
                                                </i>

                                                <input type="password"
                                                    id="password"
                                                    name="password"
                                                    class="form-control"
                                                    placeholder="Password"
                                                    required
                                                    style="
                                                    height:55px;
                                                    border-radius:50px;
                                                    padding-left:50px;
                                                    padding-right:50px;
                                                    border:none;
                                                    width:100%;
                                                    ">

                                                <!-- Tombol Mata -->
                                                <i class="fas fa-eye"
                                                    id="togglePassword"
                                                    style="
                                                    position:absolute;
                                                    right:20px;
                                                    top:20px;
                                                    color:#6b7280;
                                                    cursor:pointer;
                                                    z-index:10;
                                                    ">
                                                </i>
                                            </div>

                                        </div>
    
                                        <button type="submit"
                                            class="btn btn-user btn-block"
                                            style="
                                                background:#2563eb;
                                                color:white;
                                                border:none;
                                                border-radius:50px;
                                                height:55px;
                                                font-weight:bold;
                                                ">
                                                Login
                                        </button>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" color="white" href="<?= site_url('login/forgot_password'); ?>">
                                            Forgot Password?
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js');?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url('assets/js/sb-admin-2.min.js');?>"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function(){

        const togglePassword =
            document.getElementById('togglePassword');

        const password =
            document.getElementById('password');

        togglePassword.addEventListener('click', function(){

            if(password.type === 'password'){
                password.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            }else{
                password.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }

        });

    });
    </script>
</body>

</html>