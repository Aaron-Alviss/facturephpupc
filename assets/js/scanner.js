let codeReader;

function startScanner() {

    codeReader = new ZXing.BrowserMultiFormatReader();

    codeReader.listVideoInputDevices()
    .then(videoInputDevices => {

        // 🔥 prend la DERNIÈRE caméra = arrière sur téléphone
        const selectedDeviceId = videoInputDevices[videoInputDevices.length - 1].deviceId;

        codeReader.decodeFromVideoDevice(selectedDeviceId, 'video', (result, err) => {
            if (result) {

                console.log("Code détecté :", result.text);

                document.getElementById('code_barre').value = result.text;

                // auto ajouter
                document.querySelector('button[name="ajouter"]').click();

                // arrêter la caméra
                codeReader.reset();
            }

            if (err && !(err instanceof ZXing.NotFoundException)) {
                console.error(err);
            }
        });

    })
    .catch(err => console.error(err));
}