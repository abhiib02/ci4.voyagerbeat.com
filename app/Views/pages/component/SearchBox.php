<?php

/**
 * @var string $AllPackagesNameAndID
 * @var string $navDataInternational
 * @var string $navDataStates
 */
?>
<!-- Modal -->
<div class="modal fade" id="SearchBox" tabindex="-1" aria-labelledby="SearchBoxLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header sticky-top bg-white">
                <h1 class="modal-title fs-5 w-100" id="SearchBoxLabel">
                    <form action="/search" method="get">
                        <!-- <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" /> -->
                        <div class="input-group">
                            <span class="input-group-text" id="basic-addon1"><i class='bx bx-search'></i></span>
                            <input type="text" class="form-control searchBoxInput" placeholder="Search" aria-label="Search" name="q" aria-describedby="Search" autofocus autocomplete="off">
                            <button class="btn btn-theme btn-voyager" type="submit" id="button-addon2">Search</button>
                        </div>
                    </form>
                </h1>
            </div>
            <div class="modal-body" style="overflow-y: scroll;max-height: 50vh;" data-lenis-prevent>
                <div class="" id="hashtags">
                    <div class="d-flex gap-2 mb-2">
                        <a href="/package/winter-spiti-expedition-" aria-label="winter spiti">
                            <span class="badge rounded-pill text-bg-light border border-black pt-1">#WinterSpiti</span>
                        </a>
                        <a href="/package/kinnaur-valley-expedition" aria-label="Kinnaur">
                            <span class="badge rounded-pill text-bg-light border border-black pt-1">#kinnuar</span>
                        </a>
                        <a href="/package/chitkul-kalpa" aria-label="chitkul kalpa">
                            <span class="badge rounded-pill text-bg-light border border-black pt-1">#ChitkulKalpa</span>
                        </a>
                        <a href="/state/uttarakhand" aria-label="uttarakhand">
                            <span class="badge rounded-pill text-bg-light border border-black pt-1">#Uttarakhand</span>
                        </a>
                        <a href="/state/himachal%20pradesh" aria-label="himachal">
                            <span class="badge rounded-pill text-bg-light border border-black pt-1">#Himachal</span>
                        </a>
                    </div>
                </div>

                <div id="packagesListCount">Search For Results</div>
                <div id="packagesList" class="list-group">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div>
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal"><i class='bx bx-x'></i> Close</button>
                </div>
                <div class="hide-on-mobile">
                    <kbd>Esc</kbd> to Close <kbd>Tab</kbd> Select & Down
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const packages = <?= json_encode($AllPackagesNameAndID); ?>;

    const packagesTitleandID = packages.map((obj) => {
        return {
            PACKAGE_ID: obj.PACKAGE_ID,
            PACKAGE_NAME: obj.PACKAGE_NAME.toLowerCase(),
            SLUG: obj.SLUG.toLowerCase(),
        };
    })
    const states = <?= json_encode($navDataStates); ?>;
    const countries = <?= json_encode($navDataInternational); ?>;
</script>
<script>
    let searchInputs = document.querySelectorAll('.searchBoxInput');

    function CommandSelector(commandString) {
        let value = commandString;
        matchCommand(commandString);


    }

    function matchCommand(commandString) {
        let command = commandString.split("/")[0];
        switch (command) {
            case "#s":
            case "#state":

                generateCommandUsage('state');
                break;
            case "#c":
            case "#country":

                generateCommandUsage('country');
                break;
            default:
                //emptyList();
                break;
        }
    }



    function compareTitle(a, b) {

        // converting to uppercase to have case-insensitive comparison
        const name1 = a.PACKAGE_NAME.toLowerCase();
        const name2 = b.PACKAGE_NAME.toLowerCase();

        let comparison = 0;

        if (name1 > name2) {
            comparison = 1;
        } else if (name1 < name2) {
            comparison = -1;
        }
        return comparison;
    }

    function extractData(value) {
        let searchquery = value.toLowerCase();
        let suggestedPackages = packagesTitleandID.filter((obj) => {
            return obj.PACKAGE_NAME.includes(searchquery);
        })
        if (suggestedPackages.length != 0) {
            return suggestedPackages;
        }
        return [];


    }

    function emptyList() {
        let packagesLists = document.querySelectorAll('#packagesList');
        let hashtags = document.querySelector('#hashtags');
        hashtags.classList.remove('d-none');
        let packagesListCount = document.querySelector('#packagesListCount');
        packagesListCount.innerHTML = '';
        packagesLists.forEach((packagesList) => {
            packagesList.innerHTML = '';
        })

    };

    function generateList(packages) {

        let hashtags = document.querySelector('#hashtags');
        hashtags.classList.add('d-none');
        let packagesLists = document.querySelectorAll('#packagesList');
        let packagesListCount = document.querySelector('#packagesListCount');
        let generatedList = '';
        packagesListCount.innerHTML = '';
        packagesListCount.innerHTML = `<p class='list-count'>${packages.length} results found</p>`;

        packages.forEach((package) => {
            generatedList += `<a href="/package/${package.SLUG}" class="list-group-item list-group-item-action text-capitalize">${package.PACKAGE_NAME}</a>`;
        })
        packagesLists.forEach((packagesList) => {
            packagesList.innerHTML = generatedList;
        })

    }

    function generateCommandUsage(command) {

        let hashtags = document.querySelector('#hashtags');
        hashtags.classList.add('d-none');
        let packagesLists = document.querySelectorAll('#packagesList');
        let packagesListCount = document.querySelector('#packagesListCount');
        let generatedList = '';
        packagesListCount.innerHTML = '';
        packagesListCount.innerHTML = `<p class='list-count'>Using Command: ${command}</p>`;
        switch (command) {
            case "state":
                states.forEach((state) => {
                    generatedList += `<a href="/state/${state}" class="list-group-item list-group-item-action text-capitalize">${state}</a>`;
                })
                break;
            case "country":
                countries.forEach((country) => {
                    generatedList += `<a href="/country/${country}" class="list-group-item list-group-item-action text-capitalize">${country}</a>`;
                })
                break;
        }

        packagesLists.forEach((packagesList) => {
            packagesList.innerHTML = generatedList;
        })
    }



    searchInputs.forEach((searchInput) => {
        searchInput.addEventListener('input', (e) => {
            if (e.target.value == "") {
                emptyList();
                return 0;
            }
            if (e.target.value.startsWith("#")) {
                CommandSelector(e.target.value);
                return 0;
            } else {
                let queriedPackages = extractData(e.target.value);
                document.startViewTransition(() => {
                    generateList(queriedPackages);
                });
            }



        })
    })
</script>