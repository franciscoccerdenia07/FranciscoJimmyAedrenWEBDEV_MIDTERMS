<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <title>Cerdenia_Assignment#1[Midterms]</title>
    <style>
        .shadoww{
            box-shadow: 4px 4px 0 black;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row g-4 align-items-start">
            <div class="col-12 col-md-5">
            <div class="bg-secondary-subtle border border-4 border-black p-4">
                <form>
                    <div class="row align-items-center mb-3">
                        <div class= "col-4">
                            <label for="email" class="form-label mb-0">Email:</label>
                        </div>
                        <div class= "col-8 ">
                            <input type="email" class="form-control border border-2 border-dark"id="email" name="email">
                        </div>
                    </div>

                    <div class="row align-items-center mb-3">
                        <div class="col-4">
                            <label for="password" class="form-label mb-0 ">Password:</label>
                        </div>
                        <div class= "col-8">
                            <input type="password" class="form-control border border-2 border-dark"id="password" name="password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-light border border-3 border-dark shadoww">Login</button>
               
                    <a href="#" class="link-primary text-decoration-underline"> Forgot password?</a>
                </form>
</div>
            </div>
      
        <div class="col-12 col-md-7 ">
            <div class="text-center mb-5">
                <h1 class= "display-8 fw-semibold mb-3">Pricing</h1>
                <p class="small mx-auto">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
                    Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, 
                    when an unknown printer took a galley of type and scrambled it to make a
                    type specimen book.
                </p>
            </div>

            <div class= "row row-cols-2 row-cols-md-3 g-3 mb-5">
                <div class="col">
                    <div class="ratio ratio-16x9">
                        <img src="/leftangle.png" alt="Left angle" class="w-100 h-100 object-fit-cover border border-4 border-dark">
                    </div>
                </div>

                <div class= "col">
                    <div class="ratio ratio-16x9">
                        <img src="/top.png" class="w-100 h-100 object-fit-cover border border-4 border-dark">
                    </div>
                </div>

                <div class="col">
                    <div class="ratio ratio-16x9">
                        <img src="/rightangle.png" class="w-100 h-100 object-fit-cover border border-4 border-dark">
                    </div>
                </div>

                <div class="col">
                    <div class="ratio ratio-16x9">
                        <img src="/leftu.png"class="w-100 h-100 object-fit-cover border border-4 border-dark">
                    </div>
                </div>

                <div class="col">
                    <div class="ratio ratio-16x9">
                        <img src="/CerdeniaResumePic.png"class="w-100 h-100 object-fit-cover border border-4 border-success">
                    </div>
                </div>

                <div class="col">
                    <div class="ratio ratio-16x9">
                        <img src="/rightu.png" class="w-100 h-100 object-fit-cover border border-4 border-dark">
                    </div>
                </div>

            </div>

            <div class="comparison-container">
                <h1 class="h6 fw-bold text-center mb-4">Compare Plans</h1>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col" class="text-center">Free </th>
                                <th scope="col" class="text-center">Pro </th>
                                <th scope="col" class="text-center">Enterprise</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope= "row">Public</th>
                                <td class= "text-center">✓</td>
                                <td class= "text-center">✓</td>
                                <td class= "text-center">✓</td>
                            </tr>
                            <tr>
                                <th scope= "row">Private</th>
                                <td class= "text-center"> </td>
                                <td class= "text-center">✓ </td>
                                <td class= "text-center"></td>
                            </tr>
                            <tr>
                                <th scope="row">Permissions</th>
                                <td class="text-center"> </td>
                                <td class="text-center">✓</td>
                                <td class="text-center">✓</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>
</body>
</html>










