export default function Navbar() {
  return (
    <nav className="flex justify-center items-center gap-6 p-4 bg-gray-900 text-white">
      <a href="/" className="hover:text-blue-400 transition-colors">Home</a>
      <a href="/about" className="hover:text-blue-400 transition-colors">About</a>
      <a href="/projects" className="hover:text-blue-400 transition-colors">Projects</a>
      <a href="/contact" className="hover:text-blue-400 transition-colors">Contact</a>
    </nav>
  );
}
