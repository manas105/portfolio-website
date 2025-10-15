import { useState, useEffect } from 'react';
import { API_ENDPOINTS } from '../config/api';

export default function About() {
  const [skills, setSkills] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchSkills = async () => {
      try {
        const response = await fetch(API_ENDPOINTS.SKILLS);
        if (!response.ok) {
          throw new Error('Failed to fetch skills');
        }
        const data = await response.json();
        setSkills(data.data || []);
      } catch (err) {
        setError(err.message);
        console.error('Error fetching skills:', err);
      } finally {
        setLoading(false);
      }
    };

    fetchSkills();
  }, []);

  const getCategoryColor = (category) => {
    const colors = {
      frontend: 'bg-blue-100 text-blue-800',
      backend: 'bg-green-100 text-green-800',
      database: 'bg-purple-100 text-purple-800',
      tools: 'bg-yellow-100 text-yellow-800',
      devops: 'bg-red-100 text-red-800',
    };
    return colors[category] || 'bg-gray-100 text-gray-800';
  };

  return (
    <div className="min-h-screen flex flex-col items-center bg-gray-100 p-6 space-y-10">
      <div className="max-w-3xl bg-white shadow-lg rounded-2xl p-8">
        <h1 className="text-4xl font-bold text-gray-800 mb-4 border-b pb-2">About Me</h1>
        <p className="text-gray-600 text-lg leading-relaxed mb-4">
          Hello! I'm <span className="font-semibold text-blue-600">Manas Seal</span>, a passionate web developer 
          with experience in building modern, responsive, and user-friendly websites.
        </p>
        <p className="text-gray-600 text-lg leading-relaxed mb-4">
          I enjoy working with technologies like <span className="font-semibold text-green-600">React</span>, 
          <span className="font-semibold text-indigo-600"> Laravel</span>, and 
          <span className="font-semibold text-purple-600"> Tailwind CSS</span> to create seamless digital experiences.
        </p>
        <p className="text-gray-600 text-lg leading-relaxed">
          Apart from coding, I love learning new skills, exploring creative ideas, and staying updated with 
          the latest web trends.
        </p>
      </div>

      {/* Skills Card */}
      <div className="max-w-3xl bg-white shadow-lg rounded-2xl p-8 w-full">
        <h2 className="text-3xl font-bold text-gray-800 mb-4 border-b pb-2">Skills</h2>

        {loading ? (
          <div className="flex justify-center items-center py-8">
            <div className="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-500"></div>
          </div>
        ) : error ? (
          <div className="text-red-500 text-center p-4 bg-red-100 rounded-lg">
            Error loading skills: {error}
          </div>
        ) : skills.length > 0 ? (
          <div className="space-y-6">
            {skills.map((categoryGroup, index) => (
              <div key={index}>
                <h3 className="text-xl font-semibold text-gray-700 mb-3 capitalize">
                  {categoryGroup.category}
                </h3>
                <div className="flex flex-wrap gap-3">
                  {categoryGroup.skills.map((skill) => (
                    <div
                      key={skill.id}
                      className={`px-4 py-2 rounded-full ${getCategoryColor(categoryGroup.category)} flex items-center gap-2`}
                    >
                      <span>{skill.name}</span>
                      {skill.proficiency && (
                        <span className="text-xs opacity-75">({skill.proficiency}%)</span>
                      )}
                    </div>
                  ))}
                </div>
              </div>
            ))}
          </div>
        ) : (
          <div className="flex flex-col gap-4 mt-4">
            <span className="px-4 py-2 bg-blue-100 text-blue-800 rounded-2xl">HTML</span>
            <span className="px-4 py-2 bg-green-100 text-green-800 rounded-2xl">CSS/TailwindCSS</span>
            <span className="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full">JavaScript</span>
            <span className="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full">React</span>
            <span className="px-4 py-2 bg-purple-100 text-purple-800 rounded-full">Laravel</span>
            <span className="px-4 py-2 bg-pink-100 text-pink-800 rounded-full">JAVA</span>
            <span className="px-4 py-2 bg-red-100 text-red-800 rounded-full">Git</span>
            <span className="px-4 py-2 bg-red-100 text-red-800 rounded-full">AI/ML</span>
            <span className="px-4 py-2 bg-red-100 text-red-800 rounded-full">Python</span>
          </div>
        )}
      </div>
    </div>
  );
}
