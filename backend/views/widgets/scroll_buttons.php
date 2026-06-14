<div id="page-up" class="page-button" onclick="scrollPage(-1); return false;">↑</div>
<div id="page-down" class="page-button" onclick="scrollPage(+1); return false;">↓</div>

<style>

    .slideout-panel {
        will-change: unset;
    }

    .page-button {
        position: fixed;
        right: 20px;
        border-radius: 100px;
        line-height: 65px;
        color: #ffffff;
        width: 70px;
        height: 70px;
        background: #1e88e5;
        cursor: pointer;
        text-align: center;
        z-index: 9999;
        font-size: 30px;
    }

    #page-down {
        top: 130px;
    }

    #page-up {
        top: 50px;
    }

</style>

<script>

    function scrollPage(direction) {

        var step = 400;

        var target = $(document).scrollTop() + direction * step;
        if (target < $(document).height() - $(window).height()) {
            $('html').scrollTop(target);
        } else {
            $('html').scrollTop($(document).height() - $(window).height());
        }

    }

</script>