import React, { useState } from 'react';
import api from '../api';

export default function Login({ onLogin }) {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [isRegister, setIsRegister] = useState(false);
  const [name, setName] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const submit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');
    try {
      const url = isRegister ? '/register' : '/login';
      const data = isRegister ? { name, email, password, password_confirmation: password } : { email, password };
      const res = await api.post(url, data);
      const { token, user } = res.data;
      onLogin(user, token);
    } catch (err) {
      setError(err?.response?.data?.message || JSON.stringify(err?.response?.data || err));
    } finally {
      setLoading(false);
    }
  };

  return (
    <div style={{ marginTop: 20 }}>
      <h2>{isRegister ? 'Register' : 'Login'}</h2>
      <form onSubmit={submit}>
        {isRegister && (
          <div style={{ marginBottom: 8 }}>
            <label>Name</label><br/>
            <input value={name} onChange={(e) => setName(e.target.value)} required />
          </div>
        )}
        <div style={{ marginBottom: 8 }}>
          <label>Email</label><br/>
          <input value={email} onChange={(e) => setEmail(e.target.value)} type="email" required />
        </div>
        <div style={{ marginBottom: 8 }}>
          <label>Password</label><br/>
          <input value={password} onChange={(e) => setPassword(e.target.value)} type="password" required />
        </div>

        <div style={{ marginTop: 12 }}>
          <button type="submit" disabled={loading}>{loading ? 'Working...' : (isRegister ? 'Register' : 'Login')}</button>
          <button type="button" onClick={() => setIsRegister(!isRegister)} style={{ marginLeft: 8 }}>
            {isRegister ? 'Switch to Login' : 'Switch to Register'}
          </button>
        </div>

        {error && <div style={{ color: 'red', marginTop: 8 }}>{error}</div>}
      </form>
    </div>
  );
}