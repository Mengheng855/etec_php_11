<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="p-4">
    <a href="/">back to home</a>
    <div class="container w-50 mt-4 p-4 shadow rounded-3">
        <h2 class="text-center">Register</h2>
        <form action="/create" method="post">
            @csrf
            <div class="mb-2">
                <label for="" class="form-label">Name</label>
                <input type="text" class="form-control" name="name" placeholder="name...">
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" placeholder="email...">
            </div>
            <div class="mb-2">
                <label for="" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="password...">
            </div>
            <span>Already have accounts? <a href="/login">login</a></span>
            <button class="btn btn-primary d-flex mx-auto">Register</button>
        </form>
    </div>
</body>
</html>