import { useState, useEffect } from 'react'
import Table from '../common/Table'
import api from '../../services/api'
import { formatCurrency, formatDateTime } from '../../utils/validation'
import './PumpSales.css'

function PumpSales({ pump }) {
  const [sales, setSales] = useState([])
  const [loading, setLoading] = useState(true)
  const [filters, setFilters] = useState({
    start_date: '',
    end_date: ''
  })

  useEffect(() => {
    loadSales()
  }, [pump.id, filters])

  const loadSales = async () => {
    try {
      setLoading(true)
      const params = new URLSearchParams()
      if (filters.start_date) params.append('date_from', filters.start_date)
      if (filters.end_date) params.append('date_to', filters.end_date)
      
      const response = await api.get(`/reports/pump/${pump.id}?${params}`)
      // O backend retorna {sales: [...], total_sales, total_quantity, total_amount}
      const reportData = response.data.data
      setSales(Array.isArray(reportData?.sales) ? reportData.sales : [])
    } catch (error) {
      console.error('Erro ao carregar vendas:', error)
      setSales([])
    } finally {
      setLoading(false)
    }
  }

  const totalSales = sales.reduce((sum, sale) => sum + (parseFloat(sale.total_amount) || 0), 0)
  const totalQuantity = sales.reduce((sum, sale) => sum + (parseFloat(sale.quantity_liters) || 0), 0)

  const columns = [
    { key: 'id', label: 'ID' },
    { key: 'sale_number', label: 'Número da Venda' },
    {
      key: 'created_at',
      label: 'Data/Hora',
      render: (value) => formatDateTime(value)
    },
    { key: 'fuel.name', label: 'Combustível' },
    {
      key: 'quantity_liters',
      label: 'Quantidade (L)',
      render: (value) => `${parseFloat(value || 0).toFixed(2)} L`
    },
    {
      key: 'price_per_liter',
      label: 'Preço/L',
      render: (value) => formatCurrency(value || 0)
    },
    {
      key: 'total_amount',
      label: 'Total',
      render: (value) => formatCurrency(value || 0)
    },
    {
      key: 'payment_method',
      label: 'Pagamento',
      render: (value) => {
        const methods = {
          cash: 'Dinheiro',
          credit_card: 'Cartão de Crédito',
          debit_card: 'Cartão de Débito',
          pix: 'PIX',
          credit: 'Crédito'
        }
        return methods[value] || value
      }
    }
  ]

  return (
    <div className="pump-sales">
      <div className="sales-header">
        <h3>Vendas da Bomba {pump.code || pump.id}</h3>
        <div className="sales-filters">
          <input
            type="date"
            value={filters.start_date}
            onChange={(e) => setFilters(prev => ({ ...prev, start_date: e.target.value }))}
            placeholder="Data inicial"
          />
          <input
            type="date"
            value={filters.end_date}
            onChange={(e) => setFilters(prev => ({ ...prev, end_date: e.target.value }))}
            placeholder="Data final"
          />
        </div>
      </div>

      <div className="sales-summary">
        <div className="summary-item">
          <label>Total de Vendas:</label>
          <span>{formatCurrency(totalSales)}</span>
        </div>
        <div className="summary-item">
          <label>Quantidade Total:</label>
          <span>{totalQuantity.toFixed(2)} L</span>
        </div>
        <div className="summary-item">
          <label>Número de Vendas:</label>
          <span>{sales.length}</span>
        </div>
      </div>

      {loading ? (
        <div className="loading">Carregando...</div>
      ) : (
        <Table
          columns={columns}
          data={sales}
          emptyMessage="Nenhuma venda encontrada para este período"
        />
      )}
    </div>
  )
}

export default PumpSales

