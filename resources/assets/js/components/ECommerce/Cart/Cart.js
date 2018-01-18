import React, {Component} from 'react'
import {Overlay, Tooltip, Button} from 'react-bootstrap'
import ReactDOM from 'react-dom';

let instance = null;
export default class Cart extends Component{


    constructor(props){
        super(props)
        this.state = {
            cart: this.props.cart || {
                cartItems: []
            },
            show: false
        };
        if(!instance){
            instance = this;
        }
        this.getTarget = this.getTarget.bind(this);
        this.handleToggle = this.handleToggle.bind(this);
        this.handleCheckout = this.handleCheckout.bind(this);
    }

    static refresh(cart){
        instance.setState({
            cart: cart
        });
    }


    getTarget() {
        return ReactDOM.findDOMNode(this.refs.target);
    }

    handleToggle() {
        this.setState({ show: !this.state.show });
    }

    handleCheckout(e){
        window.location.href=this.props.checkouturl
    }

    render(){

        const sharedProps = {
            container: this,
            target: this.getTarget,
            show: this.state.show
        };

        return <span><button type="button" className="btn btn-default navbar-btn" onClick={this.handleToggle}>
                <i className="fa fa-shopping-cart"></i>
                <span className="badge">{this.state.cart.cartItems.length}</span>
        </button>

            <Overlay {...sharedProps} placement="bottom" rootClose>
                <div className="cart-contents panel panel-default" style={{
                    position: 'absolute',
                    boxShadow: '0 5px 10px rgba(0, 0, 0, 0.2)',
                    border: '1px solid #CCC',
                    borderRadius: 3,
                    marginRight: 0,
                    marginTop: 36,
                    padding: 10,
                    zIndex: 10
                }}>
                    <div className="panel-heading">Cart</div>
                    <div className="panel-body">
                        {this.state.cart.cartItems.map((item, index) => {
                            let product = item.product || item.variant;
                            return <div key={index} style={{borderBottom:'1px solid #ccc'}}>
                                <div>{product.title}</div>
                                <div>Price: Rs. {product.price}</div>
                                <div>Quantity: {item.quantity}</div>
                            </div>
                        })}
                    </div>
                    <div className="panel-footer">
                        <button type="button" className="btn btn-default" onClick={this.handleCheckout}>Checkout</button>
                    </div>
                    </div>
            </Overlay>
        </span>
    }
}
