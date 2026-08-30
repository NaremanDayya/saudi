import React from 'react';
import { Routes, Route } from 'react-router-dom';
import Layout from './components/Layout';
import Dashboard from './pages/Dashboard';
import Employees from './pages/Employees';
import Companies from './pages/Companies';
import Tasks from './pages/Tasks';

function MainApp() {
  return (
    <Layout>
      <Routes>
        <Route path="/" element={<Dashboard />} />
        <Route path="/employees" element={<Employees />} />
        <Route path="/companies" element={<Companies />} />
        <Route path="/tasks" element={<Tasks />} />
      </Routes>
    </Layout>
  );
}

export default MainApp;
