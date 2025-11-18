<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>

<body>
    <div x-data="uploader">
        <input type="file" x-ref="video">
        <button x-on:click="upload">Upload</button>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/resumablejs@1.1.0/resumable.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('uploader', () => ({
                upload() {
                    const file = this.$refs.video.files[0]
                    var r = new Resumable({
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        target: '/upload',
                        chunkSize: 1 * 1024 * 1024,
                        testChunks: false,
                    });
                    r.addFile(file)
                    r.on('fileAdded', function(file, event) {
                        r.upload()
                    });
                }
            }))
        })
    </script>
</body>

</html>
