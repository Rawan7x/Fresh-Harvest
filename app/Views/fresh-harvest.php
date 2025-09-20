<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fresh Harvest</title>
  <link rel="stylesheet" href="<?= base_url('assets/CSS/style.css') ?>" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous" />
  <script src="https://kit.fontawesome.com/414dddad80.js" crossorigin="anonymous"></script>
  <style>
    section {
      margin-top: 100px;
      margin-bottom: 100px;
    }

    .card-img-top {
      max-height: 200px;
      object-fit: cover;
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
      <a class="navbar-brand" href="#">Fresh Harvest</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a class="nav-link" href="#">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="#">News</a></li>
          <li class="nav-item"><a class="nav-link" href="#who-we-are">Who we are</a></li>
          <li class="nav-item"><a class="nav-link" href="#">My profile</a></li>
        </ul>
        <button class="btn ml-3">Basket (3)</button>
      </div>
    </div>
  </nav>

  <section class="sec container text-center">
    <h1><em>We are dedicated providers and experts in organically grown food.</em></h1>
    <button type="submit" class="btn browser-btn px-4 mt-3">Browse our shop</button>
  </section>

  <section class="row sect container mx-0 mt-3">
    <div class="col-12 col-md-6 p-2">
      <img src="<?= base_url('assets/media/let1.jpg') ?>" alt="Image 1" class="img-fluid w-100">
    </div>
    <div class="col-12 col-md-6 p-2">
      <img src="<?= base_url('assets/media/lett.png') ?>" alt="Image 2" class="img-fluid w-100">
      <p class="mt-3">Central California — <small>The person who grew these was located in Central California and, er, hopefully very well-compensated.</small></p>
    </div>
  </section>

  <section class="row container mx-0 mt-5">
    <div class="col-12 col-md-3 px-2">
      <h4><b>WHAT WE BELIEVE .. </b></h4>
    </div>
    <div class="col-12 col-md-9 px-2">
      <b>We believe in fresh, organic produce. High-quality and tasty, straight from the farm:</b> <br><br>
      Apples. Oranges. Bananas. Lemons. Limes. Strawberries. Blueberries. Carrots. Cucumbers. Bell peppers. <br>
      Tomatoes. Zucchinis. Cauliflowers. Broccoli. Spinach. Kale. Lettuce. Radishes. Sweet potatoes. <br><br>

      What are we missing? <br><br>

      Oh! Onions. Garlic. Ginger. Avocados. Eggplants. Asparagus. Pumpkin. Artichokes. Parsley. Cilantro. <br>
      Chives. Peas. Green beans. Raspberries. Blackberries. Pineapple. Mango. Papaya. Lemon balm. Sorrel. <br>
      And many more seasonal delights, all carefully selected to bring nature's freshness to your table. <br><br>

      <b>We are passionate about healthy eating. Quality produce like:</b> <br><br>
      Fresh herbs, leafy greens, root vegetables, and colorful fruits. Apples, oranges, pears, grapes, cherries, <br>
      Blueberries, raspberries. Zucchinis, eggplants, bell peppers, carrots, broccoli, cauliflower, kale, <br>
      Lettuce, spinach, beets, radishes, onions, garlic, ginger. Seasonal specialties hand-picked for you. <br><br>

      Eat fresh, stay healthy, and enjoy the best nature has to offer. Our farm-to-table produce brings <br>
      Flavor, nutrients, and joy straight to your kitchen. <br>
    </div>
  </section>

  <h1 class="container text-center mt-5">Our Products</h1>

  <section class="container text-center mt-4">
    <div class="row">
      <div class="col-12 col-md-3 mb-3">
        <div class="list-group">
          <a href="#" class="list-group-item list-group-item-action mb-2 btn">ALL ITEMS</a>
          <a href="#" class="list-group-item list-group-item-action mb-2 btn">Vegetables</a>
          <a href="#" class="list-group-item list-group-item-action mb-2 btn">Fruits</a>
          <a href="#" class="list-group-item list-group-item-action mb-2 btn">Leaf vegetables</a>
        </div>
      </div>

      <?php foreach ($projects as $project) : ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-5">
          <div class="card h-100">
            <img src="<?= base_url($project['image']); ?>" class="card-img-top img-fluid" alt="<?= $project['title'] ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= $project['title'] ?></h5>
              <p class="card-text">Price: <?= $project['price']; ?></p>
              <div class="form-group">
                <label for="my-select">Choose gram</label>
                <select id="my-select" class="form-control" name="gram">
                  <?php foreach ($project['select'] as $option) : ?>
                    <option value="<?= $option ?>"><?= $option ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <a href="#" class="btn mt-auto">Add to basket</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <footer class="site-footer pt-4 pb-2 mt-5">
    <div class="container text-center text-md-left">
      <div class="row">

        <!-- Fresh Harvest Info -->
        <div class="col-md-4 mb-4">
          <h5 class="text-uppercase" style="color:#FFF;">Fresh Harvest</h5>
          <p style="color:#e0e0d1;">Bringing organic, fresh produce straight from farm to table. Stay healthy, eat fresh!</p>
        </div>

        <!-- Quick Links -->
        <div class="col-md-4 mb-4">
          <h5 class="text-uppercase" style="color:#FFF;">Quick Links</h5>
          <ul class="footer-links list-unstyled">
            <li><a href="#">Shop</a></li>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Basket</a></li>
          </ul>
        </div>

        <!-- Follow & Subscribe -->
        <div class="col-md-4 mb-4">
          <h5 class="text-uppercase" style="color:#FFF;">Follow Us</h5>
          <a href="#" class="footer-social me-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="footer-social me-3"><i class="fab fa-x-twitter"></i></a> <!-- تم تغيير تويتر إلى منصة X -->
          <a href="#" class="footer-social me-3"><i class="fab fa-instagram"></i></a>

          <h5 class="text-uppercase mt-3" style="color:#FFF;">Subscribe to Our Newsletter</h5>
          <form>
            <div class="form-group">
              <input type="email" class="form-control" id="email" placeholder="Enter your email">
            </div>
            <button type="submit" class="btn btn-outline-light mt-2">Subscribe</button>
          </form>
        </div>

      </div>
    </div>
    <div class="text-center py-2" style="background-color: rgba(0,0,0,0.2); color:#e0e0d1;">
      © 2025 Fresh Harvest. All Rights Reserved.
    </div>
  </footer>



  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>

</html>