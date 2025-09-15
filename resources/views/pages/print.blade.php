<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table border="1" width="100">
        <thead>
            <th>ID</th>
            <th>TITLE</th>
            <th>DESCRIPTION</th>
            <th>RATING</th>
            <th>PUBLISHED</th>
            <th>DIRECTOR</th>
            <th>IMAGE</th>
        </thead>
        <tbody>
            @forelse ($data as $movie)
            <tr>
                <td>{{ $movie->id }}</td>
                <td>{{ $movie->title }}</td>
                <td>{{ $movie->description }}</td>
                <td>{{ $movie->star_rating }}</td>
                <td>{{ $movie->date_published }}</td>
                <td>{{ $movie->director }}</td>
                <td>
                    <img src="{{ public_path('_uploads/'.$movie->image) }}" alt="" width="100"></td>
                <td>
            </tr>
            @empty
                
            @endforelse
        </tbody>
    </table>
</body>
</html>