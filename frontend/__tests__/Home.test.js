import { render, screen, waitFor } from '@testing-library/react'
import Home from '../src/app/page'
import { AuthProvider } from '../src/app/context/AuthContext'
import { act } from 'react-dom/test-utils'

// Mock the API calls
jest.mock('../src/app/services/api', () => ({
  getTours: jest.fn(() => Promise.resolve([])),
}))

// Mock useRouter
jest.mock('next/navigation', () => ({
  useRouter: () => ({
    push: jest.fn(),
  }),
  usePathname: () => '/',
}))

describe('Home', () => {
  it('renders heading after loading', async () => {
    await act(async () => {
      render(
        <AuthProvider>
          <Home />
        </AuthProvider>
      )
    })

    await waitFor(() => {
      // Use a more flexible matcher since it's split into multiple elements
      const heading = screen.getByRole('heading', { level: 1 })
      expect(heading).toHaveTextContent(/Découvrez la Tunisie/i)
    })
  })
})
