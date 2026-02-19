<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Distance Calculator</title>
</head>
<body>
    <h2>Calculate Distance Between Ttwo Locations</h2>

    <div>
        <label>Latitude 1:</label>
        <input type="number" id="lat1" step="any"><br>
        <label>Longitude 1:</label>
        <input type="number" id="lng1" step="any"><br>
        <label>Latitude 2:</label>
        <input type="number" id="lat2" step="any"><br>
        <label>Longitude 2:</label>
        <input type="number" id="lng2" step="any"><br>

        <label>Unit:</label>
        <select id="unit">
            <option value="km">Kilometers</option>
            <option value="mi">Miles</option>
        </select><br>

        <button onclick="calculateDistance()">Calculate Distance</button>

        <h3 id="result"></h3>
    </div>

    <script>
        async function calculateDistance() {
            const lat1 = document.getElementById('lat1').value;
            const lng1 = document.getElementById('lng1').value;
            const lat2 = document.getElementById('lat2').value;
            const lng2 = document.getElementById('lng2').value;
            const unit = document.getElementById('unit').value;

            if(!lat1 || !lng1 || !lat2 || !lng2){
                alert('Please fill all coordinates!');
                return;
            }

            const response = await fetch('{{ route("distance.calculate") }}',{
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                },
                body: JSON.stringify({lat1, lng1, lat2, lng2, unit})
            });

            const data = await response.json();

            document.getElementById('result').textContent = data.message;
        }
    </script>
</body>
</html>
