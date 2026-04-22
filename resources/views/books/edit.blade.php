<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
</head>

<body>
    <h1>Edit Books</h1>

    <form action="/books/{{ $book->id }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Book Name:</label>
            <input type="text" name="book_name" value="{{ $book->book_name }}">
        </div>

        <div>
            <label>Book Author:</label>
            <input type="text" name="book_author" value="{{ $book->book_author }}">
        </div>

        <div>
            <label>Book Stock:</label>
            <input type="number" name="book_stock" value="{{ $book->book_stock }}">
        </div>
        
        <div>
            <label>Book Date:</label>
            <input type="date" name="book_date" value="{{ $book->book_date }}">
        </div>


        <button type="submit">Update</button>
    </form>

    <br>
    <a href="/books">Back</a>
    </body>

</html>