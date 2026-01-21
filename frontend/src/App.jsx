import { Routes, Route, Navigate } from 'react-router-dom'
import { useSelector } from 'react-redux'
import Login from './components/auth/Login'
import Dashboard from './components/dashboard/Dashboard'
import Users from './components/users/Users'
import Fuels from './components/fuels/Fuels'
import Pumps from './components/pumps/Pumps'
import Sales from './components/sales/Sales'
import Financial from './components/financial/Financial'
import Clients from './components/clients/Clients'
import Suppliers from './components/suppliers/Suppliers'
import Reports from './components/reports/Reports'
import AuditLogs from './components/audit/AuditLogs'

function App() {
  const { token } = useSelector((state) => state.auth)

  return (
    <Routes>
      <Route path="/login" element={!token ? <Login /> : <Navigate to="/dashboard" />} />
      <Route
        path="/dashboard"
        element={token ? <Dashboard /> : <Navigate to="/login" />}
      />
      <Route
        path="/users"
        element={token ? <Users /> : <Navigate to="/login" />}
      />
      <Route
        path="/fuels"
        element={token ? <Fuels /> : <Navigate to="/login" />}
      />
      <Route
        path="/pumps"
        element={token ? <Pumps /> : <Navigate to="/login" />}
      />
      <Route
        path="/sales"
        element={token ? <Sales /> : <Navigate to="/login" />}
      />
      <Route
        path="/financial"
        element={token ? <Financial /> : <Navigate to="/login" />}
      />
      <Route
        path="/clients"
        element={token ? <Clients /> : <Navigate to="/login" />}
      />
      <Route
        path="/suppliers"
        element={token ? <Suppliers /> : <Navigate to="/login" />}
      />
      <Route
        path="/reports"
        element={token ? <Reports /> : <Navigate to="/login" />}
      />
      <Route
        path="/audit-logs"
        element={token ? <AuditLogs /> : <Navigate to="/login" />}
      />
      <Route path="/" element={<Navigate to="/dashboard" />} />
    </Routes>
  )
}

export default App
