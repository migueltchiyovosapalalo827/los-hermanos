import { useEffect, useState } from 'react'
import Layout from '../common/Layout'
import Table from '../common/Table'
import Input from '../common/Input'
import Select from '../common/Select'
import api from '../../services/api'
import { formatDateTime } from '../../utils/validation'
import './AuditLogs.css'

function AuditLogs() {
  const [logs, setLogs] = useState([])
  const [loading, setLoading] = useState(true)
  const [filters, setFilters] = useState({
    start_date: '',
    end_date: '',
    user_id: '',
    action: ''
  })

  useEffect(() => {
    loadLogs()
  }, [filters])

  const loadLogs = async () => {
    try {
      setLoading(true)
      const params = new URLSearchParams()
      Object.entries(filters).forEach(([key, value]) => {
        if (value) params.append(key, value)
      })
      
      const response = await api.get(`/audit-logs?${params}`)
      setLogs(response.data.data || [])
    } catch (error) {
      console.error('Erro ao carregar logs:', error)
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
    { key: 'user_name', label: 'Usuário' },
    { key: 'action', label: 'Ação' },
    { key: 'model', label: 'Modelo' },
    { key: 'model_id', label: 'ID do Registro' },
    { key: 'description', label: 'Descrição' }
  ]

  const actionOptions = [
    { value: '', label: 'Todas as Ações' },
    { value: 'create', label: 'Criar' },
    { value: 'update', label: 'Atualizar' },
    { value: 'delete', label: 'Excluir' },
    { value: 'login', label: 'Login' },
    { value: 'logout', label: 'Logout' }
  ]

  return (
    <Layout>
      <div className="audit-logs-page">
        <h1>Logs de Auditoria</h1>

        <div className="logs-filters">
          <Input
            label="Data Inicial"
            type="date"
            value={filters.start_date}
            onChange={(e) => setFilters(prev => ({ ...prev, start_date: e.target.value }))}
          />

          <Input
            label="Data Final"
            type="date"
            value={filters.end_date}
            onChange={(e) => setFilters(prev => ({ ...prev, end_date: e.target.value }))}
          />

          <Select
            label="Ação"
            name="action"
            value={filters.action}
            onChange={(e) => setFilters(prev => ({ ...prev, action: e.target.value }))}
            options={actionOptions}
          />
        </div>

        {loading ? (
          <div className="loading">Carregando...</div>
        ) : (
          <Table
            columns={columns}
            data={logs}
            emptyMessage="Nenhum log encontrado"
          />
        )}
      </div>
    </Layout>
  )
}

export default AuditLogs

