import { useState, useEffect } from 'react'
import Table from '../common/Table'
import Button from '../common/Button'
import Modal from '../common/Modal'
import MovementForm from './MovementForm'
import api from '../../services/api'
import { formatCurrency, formatDateTime } from '../../utils/validation'
import './FinancialMovements.css'

function FinancialMovements() {
  const [movements, setMovements] = useState([])
  const [loading, setLoading] = useState(true)
  const [showForm, setShowForm] = useState(false)
  const [filters, setFilters] = useState({
    start_date: '',
    end_date: '',
    type: ''
  })

  useEffect(() => {
    loadMovements()
  }, [filters])

  const loadMovements = async () => {
    try {
      setLoading(true)
      const params = new URLSearchParams()
      if (filters.start_date) params.append('date_from', filters.start_date)
      if (filters.end_date) params.append('date_to', filters.end_date)
      if (filters.type) params.append('type', filters.type)
      
      const response = await api.get(`/financial-movements?${params}`)
      // A resposta pode vir paginada ou como array direto
      const responseData = response.data.data
      setMovements(Array.isArray(responseData) ? responseData : (responseData?.data || []))
    } catch (error) {
      console.error('Erro ao carregar movimentações:', error)
    } finally {
      setLoading(false)
    }
  }

  const columns = [
    { key: 'id', label: 'ID' },
    {
      key: 'created_at',
      label: 'Data/Hora',
      render: (value) => formatDateTime(value)
    },
    { key: 'description', label: 'Descrição' },
    {
      key: 'type',
      label: 'Tipo',
      render: (value) => value === 'income' ? 'Entrada' : 'Saída'
    },
    {
      key: 'amount',
      label: 'Valor',
      render: (value, row) => {
        const sign = row.type === 'income' ? '+' : '-'
        const formatted = formatCurrency(Math.abs(value || 0))
        return `${sign} ${formatted}`
      }
    }
  ]

  return (
    <div className="financial-movements">
      <div className="movements-header">
        <h3>Movimentações Financeiras</h3>
        <Button onClick={() => setShowForm(true)}>Nova Movimentação</Button>
      </div>

      <div className="movements-filters">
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
        <select
          value={filters.type}
          onChange={(e) => setFilters(prev => ({ ...prev, type: e.target.value }))}
        >
          <option value="">Todos os Tipos</option>
          <option value="income">Entrada</option>
          <option value="expense">Saída</option>
        </select>
      </div>

      {loading ? (
        <div className="loading">Carregando...</div>
      ) : (
        <Table
          columns={columns}
          data={movements}
          emptyMessage="Nenhuma movimentação encontrada"
        />
      )}

      <Modal
        isOpen={showForm}
        onClose={() => setShowForm(false)}
        title="Nova Movimentação"
        size="medium"
      >
        <MovementForm
          onSuccess={() => {
            setShowForm(false)
            loadMovements()
          }}
          onCancel={() => setShowForm(false)}
        />
      </Modal>
    </div>
  )
}

export default FinancialMovements

