import React, { useEffect, useState } from 'react';
import api, { loadTokenFromStorage, setAuthToken } from './api';
import Login from './components/Login';
import TodoList from './components/TodoList';

export default function App() {
  const [user, setUser] = useState(null);

  useEffect(() => {
    const token = loadTokenFromStorage();
    if (token) {
      // optionally fetch user (we will attempt to get a protected endpoint)
      api.get('/todos')
        .then(res => setUser({})) // we don't need the user object for now
        .catch(() => {
          setAuthToken(null);
          setUser(null);
        });
    }
  }, []);

  const handleLogin = (userData, token) => {
    setAuthToken(token);
    setUser(userData);
  };

  const handleLogout = async () => {
    try {
      await api.post('/logout');
    } catch (e) {
      // ignore
    }
    setAuthToken(null);
    setUser(null);
  };

  return (
    <div className="container">
      <header style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
        <h1>Todos</h1>
        {user ? (
          <button onClick={handleLogout}>Logout</button>
        ) : null}
      </header>

      {!user ? (
        <Login onLogin={handleLogin} />
      ) : (
        <TodoList />
      )}
    </div>
  );
}