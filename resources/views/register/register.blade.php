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
                        <form action="/register" method="post">
                          @csrf
                          <h3 class="display-7"><center>REGISTER</center></h3><br><br>
                            <div class="form-group mb-3">
                                <input id="name" name="name" type="text" placeholder="Name" class="form-control rounded-pill border-2 shadow-sm px-4 @error('name') is-invalid @enderror" required value="{{old('nama')}}">
                                @error('name')
                                  <div class="invalid-feedback">
                                    {{$message}}
                                  </div>
                                @enderror
                            </div><br>
                              <div class="form-group mb-3">
                                  <input id="email" name="email" type="email" placeholder="Email address" class="form-control rounded-pill border-2 shadow-sm px-4 @error('email') is-invalid @enderror" required value="{{old('email')}}">
                                  @error('email')
                                    <div class="invalid-feedback">
                                      {{$message}}
                                    </div>
                                  @enderror
                              </div><br>
                              <div class="form-group mb-3">
                                  <input id="password" name="password" type="password" placeholder="Password" required="" class="form-control rounded-pill border-2 shadow-sm px-4 text-primary @error('password') is-invalid @enderror" required value="{{old('password')}}">
                              </div><br>
                              <div class="form-group-mb-3">
                                <select name="role_id" class="form-control @error('role_id') is-invalid @enderror"
                                    id="role_id" placeholder="role_id">
                                          <option value="2"> 2 </option>
                                </select>
                        
                                @error('kategori_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                                </div><br>
                              <center><button type="submit" class="btn btn-primary btn-block mb-5 rounded-pill border-2 shadow-sm">SIGN IN</button></center><br>
                              <center><p class="mt-2 mb-3 text-body-secondary"> Sudah Punya Akun? <a href="/login">Login</a></p></center>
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
