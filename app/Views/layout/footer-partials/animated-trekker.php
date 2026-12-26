<style>
    .trekker {
        width: 100%;
        height: 106px;
        background-image: url(/assets/anim/road-mountains.svg);
        background-size: 192px;
        background-repeat: repeat-x;
        background-position: bottom;
        display: inline-flex;
    }

    .img-wrapper {
        width: 94px;
        overflow: clip;
        height: 100px;

        background-size: cover;
        background-position: 0px 0px;
        animation: walk calc(1s * var(--duration, 55)) infinite linear;
        mix-blend-mode: darken;
    }

    @keyframes walk {
        0% {
            translate: calc(-100px);
        }

        100% {
            translate: calc(100vw + 100px);
        }
    }
</style>
<div class="trekker">
    <div class="img-wrapper">
        <lord-icon
            src="/assets/anim/wired-flat-661-person-hiking.json"
            trigger="loop"
            state="loop-cycle"
            style="width: 100px; height: 100px;">
        </lord-icon>
    </div>
    <!-- <div class="img-wrapper" style="--duration:20;">
        <lord-icon
            src="/assets/anim/reindeer.json"
            trigger="loop"
            state="loop-run"
            style="width: 100px; height: 100px;">
        </lord-icon>
    </div> -->
</div>
<script>
    var lordLoaded = false;
    var io = new IntersectionObserver(function(entries) {
        if (lordLoaded || !entries.some(e => e.isIntersecting)) return;
        lordLoaded = true;
        var s = document.createElement('script');
        s.src = 'https://cdn.lordicon.com/lordicon.js';
        document.body.appendChild(s);
        io.disconnect();
    });
    document.querySelectorAll('lord-icon').forEach(function(el) {
        io.observe(el);
    });
</script>