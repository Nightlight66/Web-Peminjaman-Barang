<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head><script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.122.0">

<link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.login,.image {
  min-height: 100vh;
}

.bg-image {
  background-image: url('invent.jpg');
  background-size: cover;
  background-position: center center;
}
</style>

</head>
<body>
<div class="container-fluid">
  <div class="row no-gutter">
      <!-- The image half -->
      <div class="col-md-6 d-none d-md-flex bg-image"></div>


      <!-- The content half -->
      <div class="col-md-6 bg-light">
          <div class="login d-flex align-items-center py-5">

              <!-- Demo content-->
              
              <div class="container">
                  <div class="row">
                      <div class="col-lg-10 col-xl-7 mx-auto">
                        <form action="/" method="POST">
                          @csrf
                          @if (session()->has('success'))
                          <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{session('success')}}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" arial-label="close"></button>
                          </div>
                          @endif
                      
                          @if (session()->has('loginError'))
                          <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{session('loginError')}}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" arial-label="close"></button>
                          </div>
                          @endif
                          <h3 class="display-7"><center>LOGIN</center></h3><br><br>
                              <div class="form-group mb-3">
                                  <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Email address" required value="{{old('email')}}">
                                  @error('email')
                                    <div class="invalid-feedback">
                                      {{$message}}
                                    </div>
                                  @enderror
                              </div><br>
                              <div class="form-group mb-3">
                                  <input id="password" type="password" name="password" placeholder="Password" required="" class="form-control rounded-pill border-2 shadow-sm px-4 text-primary">
                              </div><br>
                              <center><button type="submit" class="btn btn-primary btn-block mb-5 rounded-pill border-2 shadow-sm">LOGIN</button></center><br>
                              <center><p class="mt-2 mb-3 text-body-secondary"> Belum Punya Akun? <a href="/register">Register</a></p></center>
                            </form>
                      </div>
                  </div>
              </div><!-- End -->
            

          </div>
      </div><!-- End -->

  </div>
</div>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
