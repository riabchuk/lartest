<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="font-sans antialiased">
    <div id="message">

    </div>
    <form action="{{ url('/api/tickets') }}" method="post" id="ticket">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input class="form-control" id="name" placeholder="name" required name="name">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" placeholder="name@example.com" required name="email">
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="phone" placeholder="+3809712345678" required name="phone">
        </div>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input class="form-control" id="title" placeholder="Title" required name="title">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" placeholder="Description" required name="description"></textarea>
        </div>
        <div class="mb-3">
            <label for="attachment" class="form-label">File</label>
            <input type="file" class="form-control" id="attachment" placeholder="Select file" name="attachment">
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-success" id="submit"> Send</button>
        </div>
    </form>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $('#ticket').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    $('#message').html(
                        '<div class="alert alert-success">' + res.message + '</div>'
                    );
                },
                error: function (res) {
                    console.log(res.responseJSON);
                    let errorsHtml = '';
                    if (res.status === 422 && res.responseJSON && res.responseJSON.errors) {
                        const errors = res.responseJSON.errors;
                        Object.keys(errors).forEach(function (field) {
                            const item = errors[field];
                            if (Array.isArray(item)) {
                                item.forEach(function (message) {
                                    errorsHtml += '<div>' + message + '</div>';
                                });
                            } else if (typeof item === 'string') {
                                errorsHtml += '<div>' + item + '</div>';
                            }
                        });
                    } else {
                        errorsHtml = 'Server error';
                    }
                    $('#message').html('<div class="alert alert-danger">' + errorsHtml + '</div>');
                }
            });
        });
    </script>
</body>
</html>


