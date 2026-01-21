import { useState, useEffect } from 'react'
import api from '../../services/api'
import { formatCurrency } from '../../utils/validation'
import './FinancialDashboard.css'

function FinancialDashboard() {
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadDashboardData()
  }, [])

  const loadDashboardData = async () => {
    try {
      setLoading(true)
      // Usar o relatório financeiro para obter os dados do dashboard
      const today = new Date().toISOString().split('T')[0]
      const firstDayOfMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0]
      
      const response = await api.get(`/reports/financial?date_from=${firstDayOfMonth}&date_to=${today}`)
      const reportData = response.data.data
      
      // Calcular dados do dia
      const todayMovements = (reportData?.movements || []).filter(m => {
        const movementDate = new Date(m.created_at).toISOString().split('T')[0]
        return movementDate === today
      })
      
      setData({
        daily_income: todayMovements.filter(m => m.type === 'income').reduce((sum, m) => sum + parseFloat(m.amount || 0), 0),
        daily_expense: todayMovements.filter(m => m.type === 'expense').reduce((sum, m) => sum + parseFloat(m.amount || 0), 0),
        daily_balance: todayMovements.filter(m => m.type === 'income').reduce((sum, m) => sum + parseFloat(m.amount || 0), 0) - 
                     todayMovements.filter(m => m.type === 'expense').reduce((sum, m) => sum + parseFloat(m.amount || 0), 0),
        monthly_income: reportData?.total_income || 0,
        monthly_expense: reportData?.total_expense || 0,
        monthly_balance: reportData?.balance || 0
      })
    } catch (error) {
      console.error('Erro ao carregar dados do dashboard:', error)
    } finally {
      setLoading(false)
    }
  }

  if (loading) {
    return <div className="loading">Carregando...</div>
  }

  return (
    <div className="financial-dashboard">
      <div className="dashboard-grid">
        <div className="dashboard-card">
          <h4>Receitas do Dia</h4>
          <p className="card-value positive">{formatCurrency(data?.daily_income || 0)}</p>
        </div>
        <div className="dashboard-card">
          <h4>Despesas do Dia</h4>
          <p className="card-value negative">{formatCurrency(data?.daily_expense || 0)}</p>
        </div>
        <div className="dashboard-card">
          <h4>Saldo do Dia</h4>
          <p className={`card-value ${(data?.daily_balance || 0) >= 0 ? 'positive' : 'negative'}`}>
            {formatCurrency(data?.daily_balance || 0)}
          </p>
        </div>
        <div className="dashboard-card">
          <h4>Receitas do Mês</h4>
          <p className="card-value positive">{formatCurrency(data?.monthly_income || 0)}</p>
        </div>
        <div className="dashboard-card">
          <h4>Despesas do Mês</h4>
          <p className="card-value negative">{formatCurrency(data?.monthly_expense || 0)}</p>
        </div>
        <div className="dashboard-card">
          <h4>Saldo do Mês</h4>
          <p className={`card-value ${(data?.monthly_balance || 0) >= 0 ? 'positive' : 'negative'}`}>
            {formatCurrency(data?.monthly_balance || 0)}
          </p>
        </div>
      </div>
    </div>
  )
}

export default FinancialDashboard

