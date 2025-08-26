function Header() {
  try {
    return (
      <header className="bg-white border-b border-[var(--border-color)] px-6 py-4" data-name="header" data-file="components/Header.js">
        <div className="flex items-center justify-between">
          <div className="flex items-center space-x-3">
            <div className="w-8 h-8 rounded-lg bg-[var(--primary-color)] flex items-center justify-center">
              <div className="icon-dollar-sign text-lg text-white"></div>
            </div>
            <div>
              <h1 className="text-xl font-bold text-[var(--text-primary)]">ສູນການເງິນ</h1>
              <p className="text-sm text-[var(--text-secondary)]">ການຄຸ້ມຄອງການເງິນ</p>
            </div>
          </div>
          
          <div className="flex items-center space-x-4">
            <button className="p-2 hover:bg-gray-100 rounded-lg transition-colors">
              <div className="icon-bell text-xl text-[var(--text-secondary)]"></div>
            </button>
            <div className="w-8 h-8 rounded-full bg-[var(--secondary-color)] flex items-center justify-center">
              <div className="icon-user text-lg text-[var(--primary-color)]"></div>
            </div>
          </div>
        </div>
      </header>
    );
  } catch (error) {
    console.error('Header component error:', error);
    return null;
  }
}