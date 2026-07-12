<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Inventory Report</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid #000;
        }

        th{
            background:#f2f2f2;
            padding:8px;
        }

        td{
            padding:6px;
        }

        .low{
            color:red;
            font-weight:bold;
        }

        .good{
            color:green;
            font-weight:bold;
        }

    </style>

</head>

<body>

<h2>Inventory Management System</h2>

<p>
Generated:
{{ now()->format('F d, Y h:i A') }}
</p>

<table>

<thead>

<tr>

    <th>ID</th>
    <th>Product</th>
    <th>Category</th>
    <th>Stock</th>
    <th>Minimum</th>
    <th>Price</th>
    <th>Status</th>

</tr>

</thead>

<tbody>

@foreach($products as $product)

<tr>

    <td>{{ $product->id }}</td>

    <td>{{ $product->product_name }}</td>

    <td>{{ $product->category }}</td>

    <td>{{ $product->stock }}</td>

    <td>{{ $product->minimum_stock }}</td>

    <td>₱{{ number_format($product->price,2) }}</td>

    <td>

        @if($product->stock <= $product->minimum_stock)

            <span class="low">
                LOW STOCK
            </span>

        @else

            <span class="good">
                AVAILABLE
            </span>

        @endif

    </td>

</tr>

@endforeach

</tbody>

</table>

<br>

<p>

Total Products :
<strong>{{ $products->count() }}</strong>

</p>

</body>

</html>