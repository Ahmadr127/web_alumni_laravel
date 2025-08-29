<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>SISTEM ALUMNI - ARDIANSYAH</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ url('backend/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="{{ url('backend/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition lockscreen">
    <!-- Automatic element centering -->
    <div class="lockscreen-wrapper">
        <div class="lockscreen-logo">
            <a href="#"><b>BUKU</b>KAS</a>
        </div>

        <div class="lockscreen-name">SELAMAT DATANG</div>
        <div class="lockscreen-item">
            <div class="lockscreen-image">
                <img src="{{ url('wp-upload/admin.png') }}" alt="User Image">
            </div>
            <a href="{{ route('login') }}" class="btn btn-info">ARDIANSYAH</a>
        </div>

        <div class="help-block text-center">

        </div>
        <div class="text-center">
            <a href="{{ route('login') }}">Klik Next Untuk Login</a>
        </div>
        <div class="lockscreen-footer text-center">
            Copyright &copy; LC <b><a href="https:://Ardiansyah.com" class="text-black"><br>ARDIANSYAH</a></b>

        </div>
    </div>
    <!-- /.center -->
    <!-- jQuery -->
    <script src="../../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
