<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <title>Audio Length Finder</title>
</head>
<body>
    <h2>Get Audio Length (Play Time)</h2>
    <form id="audioForm" enctype="multipart/form-data">
        <input type="file" id="audioFile" name="audio" accept="audio/*" required>
        <button type="submit">Get Length</button>
    </form>

    <h3 id="result" style="margin-top:20px; color:green;"></h3>

    <script>
        document.getElementById('audioForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            let formData = new FormData();
            let file = document.getElementById('audioFile').files[0];
            formData.append('audio', file);

            document.getElementById('result').innetText = 'Processing...';

            try {
                const response = await axios.post('/audio-length', formData, {
                    headers: {'Content-Type':'multipart/form-data'}
                });

                const {duration_formatted, duration_seconds} = response.data;

                document.getElementById('result').innerText = `Duration: ${duration_formatted} (${duration_seconds} seconds)`;
            } catch (error) {
                console.error(error)
                document.getElementById('result').innerText = 'Error getting audio length';
            }
        });
    </script>
</body>
</html>
