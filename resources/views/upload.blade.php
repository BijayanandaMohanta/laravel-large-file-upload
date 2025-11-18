<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chunk Upload</title>

    <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
</head>

<body>

    <div x-data="uploader" style="padding:20px; max-width:600px;">
        <input type="file" id="videoInput">

        <div style="margin-top:10px;">
            <progress id="uploadProgress" value="0" max="100" style="width:100%;"></progress>
        </div>

        <input type="hidden" id="uploaded_video_name" name="uploaded_video_name">

        <button x-on:click="startUpload" style="margin-top:10px;">Start Upload</button>
    </div>

    <script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/resumablejs@1.1.0/resumable.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    <script>
        document.addEventListener('alpine:init', () => {

            Alpine.data('uploader', () => ({
                pond: null,
                init() {
                    this.pond = FilePond.create(document.querySelector("#videoInput"), {
                        allowMultiple: false,
                        instantUpload: false,
                        labelIdle: "Drop video or Browse"
                    });
                },
                startUpload() {
                    // Get file from filepond
                    const pondFileObj = this.pond.getFile();
                    if (!pondFileObj) {
                        alert("Please select a file first.");
                        return;
                    }
                    const file = pondFileObj.file;
                    const r = new Resumable({
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        target: '/upload',
                        chunkSize: 2 * 1024 * 1024,
                        testChunks: false,
                        fileParameterName: 'file'
                    });
                    r.addFile(file);
                    r.on('fileAdded', () => {
                        r.upload();
                    });
                    // Progress bar
                    r.on('progress', () => {
                        let percent = Math.floor(r.progress() * 100);
                        document.getElementById("uploadProgress").value = percent;
                    });
                    // Upload complete
                    r.on('fileSuccess', (file, response) => {
                        response = JSON.parse(response);
                        if (response.finished) {
                            document.getElementById("uploaded_video_name").value = response.filename;
                            alert("Upload Completed: " + response.filename);
                        }
                    });

                }
            }));

        });
    </script>

</body>

</html>
