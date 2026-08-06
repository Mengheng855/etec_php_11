<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js" integrity="sha512-8LENNbXmzI/Gbj+OwXmqR6V4QaUAw0/porPzy1+dQoJqC0JPHedWoe0DDOTL2uHA5XXJyIsPtiMHH86pVlay6A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>
    <div class="container mt-5 p-4 shadow rounded-3">
        <!-- Button trigger modal -->
        <button id="add" type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Add Product
        </button>
        <table class="table table-hover text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>QTY</th>
                    <th>Total</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $d)
                    <tr>
                        <td>{{ $d['id'] }}</td>
                        <td>{{ $d['pro_name'] }}</td>
                        <td>{{ $d['price'] }}</td>
                        <td>{{ $d['qty'] }}</td>
                        <td>{{ $d['qty']*$d['price'] }}</td>
                        <td>
                            <img src="{{ $d['image'] }}" class="" width="30px" height="30px" alt="">
                        </td>
                        <td>
                            <a href="/delete/{{ $d['id'] }}" onclick="return confirm('are you sure?')" class="btn btn-outline-danger">Delete</a>
                            <button id="edit" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-outline-warning">Edit</button>
                        </td>
                    </tr>
                    
                @endforeach
            </tbody>

            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="form" action="/create" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" id="id">
                                <div class="mb-2">
                                    <label for="" class="form-label">Product Name</label>
                                    <input type="text" id="pro_name" class="form-control" name="pro_name" placeholder="Product...">
                                </div>
                                <div class="mb-2">
                                    <label for="" class="form-label">Price</label>
                                    <input type="number" id="price" step="0.01" class="form-control" name="price" placeholder="Price...">
                                </div>
                                <div class="mb-2">
                                    <label for="" class="form-label">QTY</label>
                                    <input type="number" id="qty"  class="form-control" name="qty" placeholder="Qty...">
                                </div>
                                <div class="mb-2">
                                    <label for="" class="form-label">Image</label>
                                    <input type="file" class="form-control" name="image">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" id="save" class="btn btn-primary">Save </button>
                                    <button type="submit" id="update" class="btn btn-warning">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </table>
    </div>
</body>
</html>
<script>
    $(document).ready(function(){
        $('#add').click(function(){
            $('#update').hide()
            $('#save').show()
            $('#exampleModalLabel').text('Add Product')
            $('#form').attr('action','/create')
            $('#form').trigger('reset')

        })
        $(document).on('click','#edit',function(){
            $('#update').show()
            $('#save').hide()
            $('#exampleModalLabel').text('Update Product')
            $('#form').attr('action','/update')
            
            const row=$(this).closest('tr')
            const id=row.find('td:eq(0)').text().trim()
            const pro_name=row.find('td:eq(1)').text().trim()
            const price=row.find('td:eq(2)').text().trim()
            const qty=row.find('td:eq(3)').text().trim()
            
            $('#id').val(id)
            $('#pro_name').val(pro_name)
            $('#price').val(price)
            $('#qty').val(qty)
        })
    })
</script>