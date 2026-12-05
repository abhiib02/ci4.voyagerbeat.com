<div class="loading">Loading posts...</div>
<div class="pt-5"></div>
<div class="text-center">
    <h1 class="display-3">Recent <span class="style-font text-bg-gif">Blogs</span></h1>
    <p>Stay updated with fresh travel ideas, hidden gems, and expert advice for every journey.</p>
</div>
<div class="container">
    <div class="flex-wrapper posts">

    </div>
</div>

<template id="post-card-template">
    <a href="#" class="post-link flex-item relative post-image" style="--url:url('');">
        <p class="post-title fs-6" style="bottom: 0%;
                left: 5%;
                translate: -0% 0%;"></p>
        <p class="post-excerpt" style="display: none;"></p>

        <div class="position-absolute" style="top: 5%;left: 5%;">
            <span class="badge rounded-pill text-bg-warning  fs-6">Blog</span>
        </div>
    </a>
</template>

<script>
    // Fetch posts from the API
    const apiUrl = 'https://voyagersbeat.com/blogs/wp-json/wp/v2/posts?page=1&per_page=4';

    fetch(apiUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error: ${response.status}`);
            }
            return response.json();
        })
        .then(posts => {
            const postsContainer = document.querySelector('.posts');
            const loadingText = document.querySelector('.loading');
            const template = document.getElementById('post-card-template');
            const parser = new DOMParser();

            if (loadingText) {
                loadingText.style.display = 'none';
            }

            const fragment = document.createDocumentFragment();

            posts.forEach(post => {
                const clone = template.content.cloneNode(true);

                const imgEl = clone.querySelector('.post-image');
                const titleEl = clone.querySelector('.post-title');
                const excerptEl = clone.querySelector('.post-excerpt');
                const linkEl = clone.querySelector('.post-link');

                const contentDoc = parser.parseFromString(post.content?.rendered || '', 'text/html');
                const extractedImg = contentDoc.querySelector('img');

                if (extractedImg && extractedImg.src) {
                    imgEl.style.setProperty('--url', `url('${extractedImg.src}')`);
                    imgEl.style.display = '';
                } else {
                    imgEl.remove();
                }

                titleEl.innerHTML = post.title?.rendered || 'Untitled';
                excerptEl.innerHTML = post.excerpt?.rendered || '';
                linkEl.href = post.link || '#';

                fragment.appendChild(clone);
            });

            postsContainer.appendChild(fragment);
        })
        .catch(error => {
            console.error('Error fetching posts:', error);
            const loadingText = document.querySelector('.loading');
            if (loadingText) {
                loadingText.textContent = 'Error loading posts.';
            }
        });
</script>