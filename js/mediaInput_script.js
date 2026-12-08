 const mediaInputs = document.getElementById('mediaInputs');
    const mediaInputsJSON = document.getElementById('mediaInputsJSON');

    function addMediaBtn() {
        mediaInputs.appendChild(createInputs());
        generateMediaDataJSON();
    }
    function addMediaBtnFromJSON(link,type) {
        mediaInputs.appendChild(createInputs(link,type));
    }

    function RemoveMediaBtn() {
        const medialinks = document.querySelectorAll('.medialink');
        const mediatypes = document.querySelectorAll('.mediatype');

        const lastlink = medialinks[medialinks.length - 1];
        const lasttype = mediatypes[mediatypes.length - 1];

        lastlink.remove();
        lasttype.remove();

        generateMediaDataJSON();
    }

    function createInputs(link='',type='') {
        const wrapperDiv = document.createElement('div');
        const urlInput = document.createElement('input');
        const mediaTypeInput = document.createElement('select');
        const fragment = document.createDocumentFragment();
        wrapperDiv.setAttribute('class', 'd-flex');
        urlInput.setAttribute('oninput', 'generateMediaDataJSON()');
        urlInput.setAttribute('class', 'form-control medialink');
        urlInput.setAttribute('value', `${link}`);
        mediaTypeInput.setAttribute('onchange', 'generateMediaDataJSON()');
        mediaTypeInput.setAttribute('class', 'form-select mediatype');
        const optionsData = [{
                value: `${type}`,
                text: `${type}`
            },
            {
                value: "image",
                text: "Image"
            },
            {
                value: "video",
                text: "Video"
            }
        ];
        optionsData.forEach((item,index) => {
           
            const option = document.createElement("option");
            option.value = item.value;
            option.textContent = item.text;
             if(index==0){
                option.selected = true;
            }
            mediaTypeInput.appendChild(option);
        });
        fragment.appendChild(urlInput);
        fragment.appendChild(mediaTypeInput);
        wrapperDiv.appendChild(fragment);
        return wrapperDiv;
    }

    function generateMediaDataJSON() {
        const medialinks = document.querySelectorAll('.medialink');
        const mediatypes = document.querySelectorAll('.mediatype');
        const count = Math.min(medialinks.length, mediatypes.length);
        const items = [];

        for (let i = 0; i < count; i++) {
            const linkEl = medialinks[i];
            const typeEl = mediatypes[i];

            const url =
                linkEl.value
            const type =
                typeEl.value

            items.push({
                url,
                type
            });
        }
        mediaInputsJSON.value = JSON.stringify(items, null, 2);
    }
    function generateMediaInputFromJSON() {
        const inputs = JSON.parse(mediaInputsJSON.value);
        const medialinks = document.querySelectorAll('.medialink');
        const mediatypes = document.querySelectorAll('.mediatype');
        const count = inputs.length;
        const items = [];

        for (let i = 0; i < count; i++) {
            addMediaBtnFromJSON(inputs[i].url,inputs[i].type);
        }
    }
    generateMediaInputFromJSON();