@extends('post.app')


@section('content')

    <style>
        .card {
            padding: 10px;
            margin-bottom: 20px;
        }

        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(1px);
            z-index: 1000;
            display: none;
        }
    </style>


    <div class="loader">

    </div>
    <div class="container" id="post_container">
        @include('post.blocks.list')
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function () {
            function LoadPostUrl(url) {
                $(".loader").fadeIn();
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (result) {
                        $("#post_container").html(result);
                        history.pushState(null, null, url);
                    },
                    error: function () {
                        alert("Error loading post url");
                    },
                    complete: function () {
                        $(".loader").fadeOut();
                    }
                })
            }

            $("#post_container").on("click", '.pagination a', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');
                LoadPostUrl(url);
            })
        })

        window.onpopstate = function (e) {
            location.reload();
        }
                </script>
@endsection
