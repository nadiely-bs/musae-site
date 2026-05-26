function toggleSidebar() {
    const sidebar = document.getElementById("sidebarFiltros");
    const overlay = document.getElementById("overlay");
    
    sidebar.classList.toggle("active");
    overlay.classList.toggle("active");
}