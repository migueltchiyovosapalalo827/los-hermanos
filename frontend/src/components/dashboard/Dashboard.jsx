import { useEffect, useState } from 'react'
import Layout from '../common/Layout'
import api from '../../services/api'
import { formatCurrency } from '../../utils/validation'
import './Dashboard.css'

function Dashboard() {
  const [dashboardData, setDashboardData] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadDashboardData()
  }, [])

  const loadDashboardData = async () => {
    try {
      setLoading(true)
      const response = await api.get('/dashboard')
      setDashboardData(response.data.data)
    } catch (error) {
      console.error('Erro ao carregar dados do dashboard:', error)
    } finally {
      setLoading(false)
    }
  }

  if (loading) {
    return (
      <Layout>
        <div className="dashboard-loading">Carregando...</div>
      </Layout>
    )
  }

  return (
    <Layout>
      <div className="dashboard">
        <h1>Dashboard</h1>

        <div className="dashboard-cards">
          <div className="dashboard-card">
            <h3>Vendas do Dia</h3>
            <p className="card-value">{formatCurrency(dashboardData?.daily_sales || 0)}</p>
            <span className="card-label">{dashboardData?.daily_sales_count || 0} vendas</span>
          </div>

          <div className="dashboard-card">
            <h3>Estoque Total</h3>
            <p className="card-value">{dashboardData?.total_stock || 0} L</p>
            <span className="card-label">{dashboardData?.fuels_count || 0} combustíveis</span>
          </div>

          <div className="dashboard-card">
            <h3>Bombas Ativas</h3>
            <p className="card-value">{dashboardData?.active_pumps || 0}</p>
            <span className="card-label">de {dashboardData?.total_pumps || 0} bombas</span>
          </div>

          <div className="dashboard-card">
            <h3>Clientes</h3>
            <p className="card-value">{dashboardData?.total_clients || 0}</p>
            <span className="card-label">clientes cadastrados</span>
          </div>
        </div>

        <div className="dashboard-alerts">
          {dashboardData?.low_stock_alerts && dashboardData.low_stock_alerts.length > 0 && (
            <div className="alert-section">
              <h3>Alertas de Estoque</h3>
              {dashboardData.low_stock_alerts.map((alert, index) => (
                <div key={index} className="alert-item alert-warning">
                  {alert.fuel_name}: Estoque em {alert.current_stock}L (mínimo: {alert.min_stock}L)
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </Layout>
  )
}

export default Dashboard
