<?php 
require "../includes/header.php"; 
require "../config/config.php";
     ?>

      <!-- Heading -->
      <h2 class="my-5 h2 text-center">Checkout</h2>

      <!--Grid row-->
      <div class="row d-flex justify-content-center align-items-center h-100 mt-5 mt-5">

        <!--Grid column-->
        <div class="col-md-12 mb-4">

          <!--Card-->
          <div class="card">

            <!--Card content-->
            <!-- Form: Submits to charge.php -->
            <form class="card-body" id="payment-form" method="POST" action="charge.php">

              <!--Grid row-->
              <div class="row">

                <!--Grid column-->
                <div class="col-md-6 mb-2">

                  <!--firstName-->
                  <div class="md-form">
                    <label for="firstName" class="">First name</label>

                    <input type="text" name="fname" id="firstName" class="form-control">
                  </div>

                </div>
                <!--Grid column-->

                <!--Grid column-->
                <div class="col-md-6 mb-2">

                  <!--lastName-->
                  <div class="md-form">
                    <label for="lastName" class="">Last name</label>

                    <input type="text" name="lname" id="lastName" class="form-control">
                  </div>

                </div>
                <!--Grid column-->

              </div>
              <!--Grid row-->

              <!--Username-->
              <div class="md-form mb-5">
                <label for="email" class="">Username</label>

                <input type="text"name="username" class="form-control" placeholder="Username" aria-describedby="basic-addon1">
              </div>

              <!--email-->
              <div class="md-form mb-5">
                <label for="email" class="">Email </label>

                <input type="text" name="email" id="email" class="form-control" placeholder="youremail@example.com">
              </div>

              <!--address-->
              <div class="md-form mb-5">
                <label for="address" class="">Address</label>

                <input type="text" name="address" id="address" class="form-control" placeholder="1234 Main St">
              </div>

             
              <!--Grid row-->
              <div class="row">

              

                <!--Grid column-->
                <div class="col-lg-4 col-md-6 mb-4">

                <input type="text" name="city" placeholder="choose city" class="form-control" id="zip" placeholder="" required>

                </div>
                <!--Grid column-->

                <!--Grid column-->
                <div class="col-lg-4 col-md-6">

                  <input type="text" placeholder="Zip Code" name="zip_code"class="form-control" id="zip" placeholder="" required>
                  <div class="invalid-feedback">
                    Zip code required.
                  </div>

                </div>
                <!--Grid column-->

              </div>
              <!--Grid row-->

            
              <hr class="mb-4">
              <button id="submit" name="submit" type="submit" class="btn btn-primary text-uppercase mr-2 px-4">Pay now</button>
            </form>

          </div>
         
        </div>
    </div>
 <?php require "../includes/footer.php"; ?>





