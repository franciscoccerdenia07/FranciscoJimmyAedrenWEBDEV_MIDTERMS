<nav class="navbar navbar-expand-lg" style="background-color: #064E3B;" data-bs-theme="dark">


  <div class="container">
    <a class="navbar-brand" href="{{route('users.index') }}">CerdeniaDespaliderasLim_FINALS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
       <span class="navbar-toggler-icon"></span>
    </button>
    
     <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
       <ul class="navbar-nav">
       
       <li class="nav-item">
        <a class="nav-link {{ request()->is('CDLWebDevFINALS/users*') ? 'active' : '' }}"href="{{ route('users.index') }}">Users</a>
        </li>

        <li class="nav-item">
        <a class="nav-link {{ request()->is('CDLWebDevFINALS/blogs*') ? 'active' : '' }}"href="{{ route('cdl.blogs.index') }}">Blogs</a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('CDLWebDevFINALS/newblogs/blogscreate') ? 'active' : '' }}"href="{{ route('blogs.blogscreate') }}">New blog</a>
        </li>

        <li class="nav-item">
        <a class="nav-link {{ request()->is('CDLWebDevFINALS/trash*') ? 'active' : '' }}" href="{{ route('trash.index') }}">Trash</a>
        </li>
      </ul>
    </div>
  </div>
</nav>



