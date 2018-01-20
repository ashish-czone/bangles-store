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

        return <div className="header-wrapicon1">
            <a className="m-t-15 dis-block" onClick={this.handleToggle}>
                <i className="fa fa-shopping-cart cart-icon"></i>
                <span className="badge header-notification-count">{this.state.cart.cartItems.length}</span>
            </a>

           <div className={this.state.show? "header-cart show-header-dropdown": "header-cart"}>
                    <ul className="header-cart-wrapitem">
                        {this.state.cart.cartItems.map((item, index) => {
                            let product = item.product || item.variant;
                            return <li key={index} style={{borderBottom:'1px solid #ccc'}}>
                                <div>{product.title}</div>
                                <div>Price: Rs. {product.price}</div>
                                <div>Quantity: {item.quantity}</div>
                            </li>
                        })}
                    </ul>
                    <div className="panel-footer">
                        <button type="button" className="btn btn-default" onClick={this.handleCheckout}>Checkout</button>
                    </div>
           </div>
        </div>
    }
}
