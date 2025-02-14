<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un immeuble</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Ajouter un immeuble</h2>
    <form action="{{ route('immeubles.update') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nom">Nom:</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="address">Adresse:</label>
            <input type="text" class="form-control" id="adresse" name="adresse" required>
        </div>
        <div class="form-group">
            <label for="etages">Étages:</label>
            <input type="number" class="form-control" id="etages" name="etages" required></textarea>
        </div>
        <div class="form-group">
            <label for="garages">Garages:</label>
            <input type="number" class="form-control" id="garages" name="garages" required>
        </div>
        <div class="form-group">
            <label for="population">Nombre de copropriétaires:</label>
            <input type="text" class="form-control" id="population" name="population" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
</body>
</html>