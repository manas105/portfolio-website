import React, { useEffect, useState } from 'react';
import { motion, AnimatePresence } from "framer-motion";
import profilepic from '../assets/profilepic.jpg'

const Home = () => {

  const lines = [
    "A Full Stack Developer",
    "Building Modern Web Experiences",
    "Turning Ideas into Reality"
  ];

  const [currentLine, setCurrentLine] = useState(0);

  useEffect(() => {
    const interval = setInterval(() => {
      setCurrentLine((prev) => (prev + 1) % lines.length);
    }, 3000);
    return () => clearInterval(interval);
  }, []);

    return (
    <div className="min-h-screen flex justify-center items-center px-4 bg-gray-100">
      
      <div className="relative bg-white shadow-xl rounded-2xl p-10 pt-16 max-w-xl text-center space-y-6">

       
        <div className="absolute -top-22 left-1/2 transform -translate-x-1/2">
          <img
            src={profilepic}
            alt="Profile"
            className="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-white"
          />
        </div>

      
        <h1 className="text-4xl md:text-6xl font-extrabold text-blue-600">
          Hi, I am Manas Seal
        </h1>

        <div className="h-10 flex justify-center items-center overflow-hidden">
          <AnimatePresence mode="wait">
            <motion.p
              key={currentLine}
              className="md:text-xl text-gray-700"
              initial={{ y: 30, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              exit={{ y: -30, opacity: 0 }}
              transition={{ duration: 0.5 }}
            >
              {lines[currentLine]}
            </motion.p>
          </AnimatePresence>
        </div>

      </div>
    </div>
  );

}

export default Home;
