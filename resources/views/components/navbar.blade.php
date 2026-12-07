<nav class="navbar" aria-label="Main navigation">
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="nav-burger" aria-label="Toggle menu">&#9776;</label>

    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'active' : '' }}">Menu</a></li>
        <li><a href="{{ route('order') }}" class="{{ request()->routeIs('order') ? 'active' : '' }}">Order</a></li>
        <li><a href="{{ route('track') }}" class="{{ request()->routeIs('track', 'orders.show') ? 'active' : '' }}">Track Order</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
    </ul>
</nav>
