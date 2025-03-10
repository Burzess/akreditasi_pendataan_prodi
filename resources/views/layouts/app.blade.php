<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width" />
    <title>@yield('title', '')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
    <link rel="icon" href="{{ asset('images/logo_itats.png') }}" type="image/png">
    @yield('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <!-- Sidebar -->
    @include('layouts.sidebar')
    {{-- <x-sidebar user="{{ Auth::user()->name }}" /> --}}

    <!-- Main Content -->
    <div class="sm:ml-64 p-4">
        <div class="p-4">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
    <script>
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar-multi-level-sidebar');
            const button = document.querySelector('[data-drawer-toggle="sidebar-multi-level-sidebar"]');

            if (!sidebar.contains(event.target) && !button.contains(event.target)) {
                sidebar.classList.add('-translate-x-full');
            }
        });

        document.querySelectorAll("[data-collapse-toggle]").forEach((button) => {
            button.addEventListener("click", () => {
                const target = document.getElementById(button.getAttribute("aria-controls"));
                console.log(`Button clicked for target: ${target.id}`);

                if (target.classList.contains("hidden")) {
                    console.log(`Target is hidden, showing it.`);
                    target.classList.remove("hidden");
                    target.style.height = "0px";
                    target.style.overflow = "hidden";
                    button.classList.add("bg-blue-700");

                    requestAnimationFrame(() => {
                        console.log(`Setting target height to its scroll height.`);
                        target.style.height = target.scrollHeight + "px";
                    });

                    target.addEventListener("transitionend", function removeInlineStyle(event) {
                        if (event.propertyName === "height" && !target.classList.contains(
                            "hidden")) {
                            console.log(`Transition end, removing inline styles.`);
                            target.style.removeProperty("height");
                            target.style.removeProperty("overflow");
                            target.removeEventListener("transitionend", removeInlineStyle);
                        }
                    }, {
                        once: true
                    });

                } else {
                    console.log(`Target is visible, hiding it.`);
                    target.style.height = `${target.scrollHeight}px`;

                    requestAnimationFrame(() => {
                        console.log(`Setting target height to 0 after allowing for scrollHeight.`);
                        target.style.height = "0px";
                        button.classList.remove("bg-blue-700");
                    });

                    target.addEventListener("transitionend", function hideElement(event) {
                        if (event.propertyName === "height" && target.classList.contains(
                            "hidden")) {
                            console.log(`Transition end, ensuring target remains hidden.`);
                            target.classList.add("hidden");
                            target.style.removeProperty("height");
                            target.style.removeProperty("overflow");
                            target.removeEventListener("transitionend", hideElement);
                        }
                    }, {
                        once: true
                    });
                }
            });
        });
    </script>
    <!-- Custom Scripts -->
    @yield('scripts')

</body>

</html>
