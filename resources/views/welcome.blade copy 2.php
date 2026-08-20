<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> OpenTable Clone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="bg-dark text-white py-2">
        <div class="container d-flex justify-content-end">
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="languageDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    EN
                </button>
                <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                    <li><a class="dropdown-item" href="#">English</a></li>
                    <li><a class="dropdown-item" href="#">Español</a></li>
                    <li><a class="dropdown-item" href="#">Français</a></li>
                    <li><a class="dropdown-item" href="#">Deutsch</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div class="container mt-2">
        <nav class="navbar navbar-light bg-light px-4 d-flex justify-content-between">
            <div class="d-flex align-items-center">
                <img src="assets/product_img/9a7c9f8fa2ec8369b49b49ff122631bc1741060581.png" width="30"
                    height="30" class="d-inline-block align-top me-2" alt="">
                <span class="fw-bold">OpenTable</span>
            </div>
            <button class="btn btn-primary">Sign In</button>
        </nav>
    </div>

    <div class="container mt-4 text-center">
        <div class="row g-3">
            <form action="{{ route('searchresturent') }}">
            <div class="col-md-2"><input type="date" class="form-control"></div>
            <div class="col-md-2"> <input type="time" class="form-control " value="19:00"></div>
            <div class="col-md-3"><select class="form-control">
                    <option disabled selected>Select People </option>
                    <option value="2">2 People</option>
                    <option value="3">3 People</option>
                    <option value="4">4 People</option>
                    <option value="5">5 People</option>
                    <option value="6">6 People</option>
                    <option value="7">7 People</option>
                    <option value="8">8 People</option>
                    <option value="9">9 People</option>
                    <option value="10">10 People</option>
                </select></div>
            <div class="col-md-3"><input type="text" class="form-control "
                    placeholder="Location, Restaurant, or Cuisine"></div>
            <div class="col-md-2"><button class="btn btn-lg btn-danger">Let's Go</button></div>
            <!-- <div class="col-md-2">fdfd</div> -->

            <p class="text-muted">It looks like you're in Sindh. Not correct? <a href="#" class="text-danger">Get
                    current location</a></p>

            </form>
        </div>
    </div>





    <div class="container mt-4">
        <h3>Explore OpenTable</h3>
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" href="#">Most popular cities in the United Kingdom</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Most popular global cities</a>
            </li>
        </ul>

        <div class="row mt-3">
            <div class="col-md-4">
                <ul class="list-unstyled">
                    <li>London</li>
                    <li>Manchester</li>
                    <li>Birmingham</li>
                    <li>Leeds</li>
                    <li>Glasgow</li>
                </ul>
            </div>
            <div class="col-md-4">
                <ul class="list-unstyled">
                    <li>Liverpool</li>
                    <li>Edinburgh</li>
                    <li>Sheffield</li>
                    <li>Bristol</li>
                    <li>Cardiff</li>
                </ul>
            </div>
            <div class="col-md-4">
                <ul class="list-unstyled">
                    <li>Newcastle</li>
                    <li>Nottingham</li>
                    <li>Southampton</li>
                    <li>Leicester</li>
                    <li>Brighton</li>
                </ul>
            </div>
        </div>



    </div>
    <div class="container gradient-bg mt-4">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left text section -->
                <div class="col-md-6">
                    <h1>Restaurateurs: Dig into the world's most complete restaurant platform</h1>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. <br />

                    </p>
                    <div class="mb-4">
                        <a href="#" class="btn btn-danger btn-custom">Learn More</a>
                        <a href="#" class="btn btn-outline-light">View Plans & Pricing</a>
                    </div>
                </div>
                <!-- Right image section -->
                <div class="col-md-6 text-center">
                    <img src="assets/product_img/restaurateurs-DVX5UIGJ.png" class="img-fluid"
                        alt="Restaurant Platform Demo" />
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <p class="mb-0">
                        Favorite restaurant not yet on OpenTable?
                        <a href="#" class="text-white text-decoration-underline">
                            Suggest a restaurant
                        </a>.
                    </p>
                </div>
            </div>
        </div>
    </div>


    <div class="container-fluid mt-3 py-5 bg-light">
        <div class="container mt-3 py-5">
            <div class="row text-center text-md-left">
                <!-- Column 1: About Us -->
                <div class="col-md-3 mb-4">
                    <h5 class="text-uppercase font-weight-bold">About Us</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-dark">jsnjsn</a></li>
                        <li><a href="#" class="text-dark">jsnjsn</a></li>
                        <li><a href="#" class="text-dark">jsnjsn</a></li>
                    </ul>
                </div>

                <!-- Column 2: Open Table -->
                <div class="col-md-3 mb-4">
                    <h5 class="text-uppercase font-weight-bold">Open Table</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-dark">Contact Us</a></li>
                        <li><a href="#" class="text-dark">Blogs</a></li>
                        <li><a href="#" class="text-dark">Careers</a></li>
                    </ul>
                </div>

                <!-- Column 3: Open Table -->
                <div class="col-md-3 mb-4">
                    <h5 class="text-uppercase font-weight-bold">Open Table</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-dark">Contact Us</a></li>
                        <li><a href="#" class="text-dark">Blogs</a></li>
                        <li><a href="#" class="text-dark">Careers</a></li>
                    </ul>
                </div>

                <!-- Column 4: Open Table -->
                <div class="col-md-3 mb-4">
                    <h5 class="text-uppercase font-weight-bold">Open Table</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-dark">Contact Us</a></li>
                        <li><a href="#" class="text-dark">Blogs</a></li>
                        <li><a href="#" class="text-dark">Careers</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom: Copyright -->
            <div class="row mt-5">
                <div class="col text-center">
                    <p class="text-muted">© 2025 Your Company Name. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let a = document.querySelectorAll('body'); // QuerySelectorAll with correct capitalization
        a.forEach(function(element) {
            element.style.backgroundColor = 'red'; // Apply 'red' background color to each body element
        });

        function greet() {
            console.log("djfndjnfdjnfjd");
        }
    </script>

</body>

</html>
