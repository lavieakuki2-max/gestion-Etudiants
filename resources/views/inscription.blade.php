<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription etudiants</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            max-width: 400px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }

    </style>
</head>
<body>
    

    @if(session('success'))
        <div style="background: #e0ffe0; border: 1px solid #0a0; padding: 8px; margin-bottom: 12px;">
            {{ session('success') }}
        </div>
    @endif

    @error('nom')<div style="color: red;">{{ $message }}</div>@enderror
    @error('postnom')<div style="color: red;">{{ $message }}</div>@enderror
    @error('age')<div style="color: red;">{{ $message }}</div>@enderror

    <form action="{{ route('etudiant.store') }}" method="POST">
        <h1>inscription etudiants</h1>
        @csrf
        <label for="nom">Nom:</label>
        <input type="text" id="nom" name="nom" required><br><br>

        <label for="postnom">Postnom:</label>
        <input type="text" id="postnom" name="postnom" required><br><br>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" required><br><br>

        <button type="submit">S'inscrire</button>
    </form>
    
</body>
</html>