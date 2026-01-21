import { useState } from 'react'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Modal from '../common/Modal'
import Alert from '../common/Alert'
import CashOpen from './CashOpen'
import CashClose from './CashClose'
import FinancialMovements from './FinancialMovements'
import FinancialDashboard from './FinancialDashboard'
import './Financial.css'

function Financial() {
  const [showOpenCash, setShowOpenCash] = useState(false)
  const [showCloseCash, setShowCloseCash] = useState(false)
  const [showMovements, setShowMovements] = useState(false)
  const [showDashboard, setShowDashboard] = useState(false)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)

  return (
    <Layout>
      <div className="financial-page">
        <div className="page-header">
          <h1>Financeiro</h1>
          <div className="header-actions">
            <Button variant="success" onClick={() => setShowDashboard(true)}>
              Dashboard
            </Button>
            <Button variant="warning" onClick={() => setShowMovements(true)}>
              Movimentações
            </Button>
            <Button variant="primary" onClick={() => setShowOpenCash(true)}>
              Abrir Caixa
            </Button>
            <Button variant="danger" onClick={() => setShowCloseCash(true)}>
              Fechar Caixa
            </Button>
          </div>
        </div>

        {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
        {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

        <div className="financial-summary">
          <div className="summary-card">
            <h3>Caixa do Dia</h3>
            <p className="summary-value">KZ 0,00</p>
          </div>
          <div className="summary-card">
            <h3>Vendas do Dia</h3>
            <p className="summary-value">KZ 0,00</p>
          </div>
          <div className="summary-card">
            <h3>Movimentações</h3>
            <p className="summary-value">0</p>
          </div>
        </div>

        <Modal
          isOpen={showOpenCash}
          onClose={() => setShowOpenCash(false)}
          title="Abertura de Caixa"
          size="medium"
        >
          <CashOpen
            onSuccess={() => {
              setShowOpenCash(false)
              setSuccess('Caixa aberto com sucesso!')
              setTimeout(() => setSuccess(null), 3000)
            }}
            onCancel={() => setShowOpenCash(false)}
          />
        </Modal>

        <Modal
          isOpen={showCloseCash}
          onClose={() => setShowCloseCash(false)}
          title="Fechamento de Caixa"
          size="medium"
        >
          <CashClose
            onSuccess={() => {
              setShowCloseCash(false)
              setSuccess('Caixa fechado com sucesso!')
              setTimeout(() => setSuccess(null), 3000)
            }}
            onCancel={() => setShowCloseCash(false)}
          />
        </Modal>

        <Modal
          isOpen={showMovements}
          onClose={() => setShowMovements(false)}
          title="Movimentações Financeiras"
          size="large"
        >
          <FinancialMovements />
        </Modal>

        <Modal
          isOpen={showDashboard}
          onClose={() => setShowDashboard(false)}
          title="Dashboard Financeiro"
          size="large"
        >
          <FinancialDashboard />
        </Modal>
      </div>
    </Layout>
  )
}

export default Financial

