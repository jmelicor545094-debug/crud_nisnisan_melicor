<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Books List</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>

    <body>
        <div class="container">
            <h1>Books</h1>

            <form action="/books_saved" method="POST" class="books-form">
                @csrf

                <div class="form-group">
                    <label for="book_name">Book Name:</label>
                    <input type="text" id="book_name" name="book_name">
                </div>
                <div class="form-group">
                    <label for="book_author">Book Author:</label>
                    <input type="text" id="book_author" name="book_author">
                </div>
                <div class="form-group">
                    <label for="book_stock">Book Stock:</label>
                    <input type="number" id="book_stock" name="book_stock">
                </div>
                <div class="form-group">
                    <label for="book_date">Book Date:</label>
                    <input type="date" id="book_date" name="book_date"> 
                </div>
                <button type="submit">Add Book</button>
            </form>
            <hr>
            <table class="books-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Book Name</th>
                        <th>Book Author</th>
                        <th>Book Stock</th>
                        <th>Book Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $book )
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->book_name }}</td>
                        <td>{{ $book->book_author }}</td>
                        <td>{{ $book->book_stock }}</td>
                        <td>{{ $book->book_date }}</td>
                        <td>
                            <a href="/books/{{ $book->id }}/edit">Edit</a>
                            <form action="/books/{{ $book->id }}" method="POST" 
                            style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                    
                    @endforeach
            </table>

        </div>
    </body>
    