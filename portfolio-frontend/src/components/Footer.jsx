import React from 'react'


const Footer = () => {
  return (
<footer className="bg-gray-800 text-white text-center py-6 mt-20">
  <p className="text-sm">&copy; {new Date().getFullYear()} Manas Seal. All rights reserved.</p>
  <div className="flex justify-center space-x-4 mt-4">
    <a href="https://github.com/manas105" target="_blank" rel="noopener noreferrer" className="hover:text-blue-400">GitHub</a>
    <a href="https://linkedin.com/in/manash-seal-3b1a25207

" target="_blank" rel="noopener noreferrer" className="hover:text-blue-400">LinkedIn</a>
    <a href="mailto:manashseal115@gmail.com" className="hover:text-blue-400">Email</a>
  </div>
</footer>

  )
}

export default Footer
